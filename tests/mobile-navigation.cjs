const fs=require('node:fs'),path=require('node:path'),assert=require('node:assert/strict');
(async()=>{
 const fixture=JSON.parse(fs.readFileSync(path.join(__dirname,'../storage/anti-spoof-fixture.json'),'utf8'));
 const pages=await(await fetch('http://localhost:9223/json/list')).json();const ws=new WebSocket(pages.find(p=>p.type==='page').webSocketDebuggerUrl);await new Promise((resolve,reject)=>{ws.onopen=resolve;ws.onerror=reject;});let serial=0;const pending=new Map(),errors=[];
 ws.onmessage=event=>{const data=JSON.parse(event.data);if(data.id){const p=pending.get(data.id);pending.delete(data.id);data.error?p.reject(data.error):p.resolve(data.result);}else if(data.method==='Runtime.exceptionThrown')errors.push(data.params.exceptionDetails.exception?.description);};
 const send=(method,params={})=>new Promise((resolve,reject)=>{const id=++serial;pending.set(id,{resolve,reject});ws.send(JSON.stringify({id,method,params}));});
 const evaluate=async expression=>{const r=await send('Runtime.evaluate',{expression,awaitPromise:true,returnByValue:true});if(r.exceptionDetails)throw Error(r.exceptionDetails.exception?.description);return r.result.value;};
 const wait=async expression=>{for(let i=0;i<100;i++){if(await evaluate(expression))return;await new Promise(resolve=>setTimeout(resolve,100));}throw Error('Timeout '+expression);};
 await send('Runtime.enable');await send('Page.enable');await send('Page.navigate',{url:'http://localhost/terpho_hris/index.html'});await wait("!!document.getElementById('login-form')");await evaluate(`document.getElementById('username').value=${JSON.stringify(fixture.username)};document.getElementById('password').value=${JSON.stringify(fixture.password)};document.getElementById('login-form').requestSubmit()`);await wait("!!document.getElementById('study-cards')");
 // Include an extra account action to exercise the larger administrator menu layout.
 await evaluate("const extra=document.createElement('button');extra.className='secondary';extra.textContent='User logins';document.querySelector('.header-actions').prepend(extra)");
 for(const [width,height] of [[320,568],[360,640],[390,844],[568,320],[768,1024],[1440,900]]){
  await send('Emulation.setDeviceMetricsOverride',{width,height,deviceScaleFactor:1,mobile:width<=800});await evaluate('closeNavigation();document.getElementById("account-menu").open=false;window.scrollTo(0,0)');
  assert(await evaluate(`document.documentElement.scrollWidth<=${width+1}`),'Page overflow '+width);
  if(width<=800){
   assert(await evaluate("getComputedStyle(document.getElementById('workspace-sidebar')).display==='none'"));assert(await evaluate("document.querySelector('header').getBoundingClientRect().height<=80"));
   await evaluate("document.getElementById('nav-toggle').click()");assert(await evaluate("document.getElementById('nav-toggle').getAttribute('aria-expanded')==='true'"));
   const bounds=await evaluate("(()=>{const box=document.getElementById('workspace-sidebar').getBoundingClientRect();return {left:box.left,right:box.right,bottom:box.bottom,top:box.top}})()");assert(bounds.left>=0&&bounds.right<=width+1&&bounds.bottom<=height+1);
   await evaluate("document.querySelector('#study-nav button').click()");await wait("!!document.getElementById('study-cards')");assert(await evaluate("!document.body.classList.contains('nav-open')"));
  }else assert(await evaluate("getComputedStyle(document.getElementById('workspace-sidebar')).display!=='none'"));
  await evaluate("document.querySelector('#account-menu summary').click()");assert(await evaluate("document.getElementById('account-menu').open"));
  const box=await evaluate("(()=>{const b=document.querySelector('.header-actions').getBoundingClientRect();return {left:b.left,right:b.right,bottom:b.bottom}})()");assert(box.left>=0&&box.right<=width+1&&box.bottom<=height+1,JSON.stringify({width,height,box}));
  await evaluate("document.getElementById('password-button').click()");assert(await evaluate("document.getElementById('password-dialog').open && !document.getElementById('account-menu').open"));await evaluate("document.getElementById('close-password').click()");
  if(width===390){await evaluate("document.getElementById('signed-in').textContent='justine'");const shot=await send('Page.captureScreenshot',{format:'png'});fs.writeFileSync('storage/mobile-workspace.png',Buffer.from(shot.data,'base64'));}
 }
 assert.deepEqual(errors,[]);await evaluate("document.querySelector('#account-menu summary').click();document.getElementById('logout-button').click()");await wait("!!document.getElementById('login-form')");console.log('PASS: compact header, collapsed mobile navigation, drawer boundaries, automatic close, account options and password dialog, desktop sidebar, no page overflow at six sizes, no runtime errors.');ws.close();
})().catch(error=>{console.error(error);process.exit(1)});
