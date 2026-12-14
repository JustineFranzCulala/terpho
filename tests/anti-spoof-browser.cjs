const fs=require('node:fs'),assert=require('node:assert/strict'),path=require('node:path');
(async()=>{
 const fixture=JSON.parse(fs.readFileSync(path.join(__dirname,'../storage/anti-spoof-fixture.json'),'utf8'));
 const pages=await(await fetch('http://localhost:9223/json/list')).json();const socket=new WebSocket(pages.find(p=>p.type==='page').webSocketDebuggerUrl);
 await new Promise((resolve,reject)=>{socket.onopen=resolve;socket.onerror=reject;});
 let serial=0;const pending=new Map(),errors=[],clockCalls=[];
 socket.onmessage=event=>{const data=JSON.parse(event.data);if(data.id){const waiter=pending.get(data.id);pending.delete(data.id);data.error?waiter.reject(data.error):waiter.resolve(data.result);}else if(data.method==='Runtime.exceptionThrown')errors.push(data.params.exceptionDetails.exception?.description);else if(data.method==='Network.requestWillBeSent'&&data.params.request.url.includes('action=study_clock'))clockCalls.push(data.params.request.url);};
 const send=(method,params={})=>new Promise((resolve,reject)=>{const id=++serial;pending.set(id,{resolve,reject});socket.send(JSON.stringify({id,method,params}));});
 const evaluate=async expression=>{const result=await send('Runtime.evaluate',{expression,awaitPromise:true,returnByValue:true});if(result.exceptionDetails)throw Error(result.exceptionDetails.exception?.description);return result.result.value;};
 const wait=async expression=>{for(let i=0;i<100;i++){if(await evaluate(expression))return;await new Promise(resolve=>setTimeout(resolve,200));}throw Error('Timeout: '+expression);};
 await send('Runtime.enable');await send('Network.enable');await send('Page.enable');
 await send('Page.navigate',{url:'http://localhost/terpho_hris/index.html'});await wait("!!document.getElementById('login-form')");
 await evaluate(`document.getElementById('username').value=${JSON.stringify(fixture.username)};document.getElementById('password').value=${JSON.stringify(fixture.password)};document.getElementById('login-form').requestSubmit()`);
 await wait("!!document.getElementById('study-cards')");
 for(const intent of ['in','out']){
  await evaluate("studyCamera('clock')");await wait("document.getElementById('face-video').videoWidth>0");
  await evaluate(`document.querySelectorAll('#camera-actions button')[${intent==='in'?0:1}].click()`);
  await wait("/photo|screen|repeated|failed|match/i.test(document.getElementById('camera-message').textContent)");
  console.log('Still-image webcam blocked for time '+intent+': '+await evaluate("document.getElementById('camera-message').textContent"));
  assert(await evaluate("document.getElementById('camera-dialog').open"));
  await evaluate("document.getElementById('close-camera').click()");
  await new Promise(resolve=>setTimeout(resolve,3100));
 }
 const count=await evaluate("request('records',{params:{table:'tbl_attendance'}}).then(data=>data.total)");assert.equal(count,0);assert.equal(clockCalls.length,0);assert.deepEqual(errors,[]);
 await evaluate("document.getElementById('logout-button').click()");await wait("!!document.getElementById('login-form')");
 console.log('PASS: actual browser camera flow blocks a still picture for both actions, no attendance-finalization request, no attendance row, no browser runtime errors.');socket.close();
})().catch(error=>{console.error(error);process.exit(1)});
