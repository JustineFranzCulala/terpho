const fs=require('node:fs'),path=require('node:path'),assert=require('node:assert/strict');
(async()=>{
 const fixture=JSON.parse(fs.readFileSync(path.join(__dirname,'../storage/anti-spoof-fixture.json'),'utf8'));
 const pages=await(await fetch('http://localhost:9223/json/list')).json();const ws=new WebSocket(pages.find(p=>p.type==='page').webSocketDebuggerUrl);
 await new Promise((resolve,reject)=>{ws.onopen=resolve;ws.onerror=reject;});let serial=0;const pending=new Map(),errors=[];
 ws.onmessage=event=>{const data=JSON.parse(event.data);if(data.id){const waiter=pending.get(data.id);pending.delete(data.id);data.error?waiter.reject(data.error):waiter.resolve(data.result);}else if(data.method==='Runtime.exceptionThrown')errors.push(data.params.exceptionDetails.exception?.description);};
 const send=(method,params={})=>new Promise((resolve,reject)=>{const id=++serial;pending.set(id,{resolve,reject});ws.send(JSON.stringify({id,method,params}));});
 const evaluate=async expression=>{const r=await send('Runtime.evaluate',{expression,awaitPromise:true,returnByValue:true});if(r.exceptionDetails)throw Error(r.exceptionDetails.exception?.description);return r.result.value;};
 const wait=async expression=>{for(let i=0;i<60;i++){if(await evaluate(expression))return;await new Promise(resolve=>setTimeout(resolve,100));}throw Error('Timeout '+expression);};
 await send('Runtime.enable');await send('Page.enable');await send('Page.navigate',{url:'http://localhost/terpho_hris/index.html'});await wait("!!document.getElementById('login-form')");
 await evaluate(`document.getElementById('username').value=${JSON.stringify(fixture.username)};document.getElementById('password').value=${JSON.stringify(fixture.password)};document.getElementById('login-form').requestSubmit()`);await wait("!!document.getElementById('study-cards')");
 await evaluate("navigator.mediaDevices.getUserMedia=async()=>{const canvas=document.createElement('canvas');canvas.width=640;canvas.height=480;const ctx=canvas.getContext('2d');ctx.fillStyle='#172b4d';ctx.fillRect(0,0,640,480);ctx.fillStyle='white';ctx.font='22px sans-serif';ctx.fillText('Camera preview layout test',170,240);return canvas.captureStream(10)}");
 const sizes=[[320,568],[360,640],[390,844],[768,1024],[1440,900],[844,390],[568,320]];
 for(const [width,height] of sizes){
  await send('Emulation.setDeviceMetricsOverride',{width,height,deviceScaleFactor:1,mobile:width<900});
  await evaluate("studyCamera('clock')");await wait("document.getElementById('face-video').videoWidth>0");
  for(const mode of ['ready','challenge','error']){
   await evaluate(`(()=>{const instruction=document.getElementById('camera-instruction');instruction.hidden=${mode!=='challenge'};document.getElementById('camera-step').textContent='Step 2 of 3';document.getElementById('camera-direction').textContent='YOUR RIGHT →';document.getElementById('camera-prompt').textContent='Turn your head slightly to YOUR RIGHT. Keep both eyes visible.';document.getElementById('camera-progress').innerHTML='<span class="done"></span><span class="current"></span><span></span>';document.getElementById('camera-message').textContent=${JSON.stringify(mode==='error'?'Photo or screen presentation suspected. Use your live face, not a phone image or printed picture. Close the camera and try again in good lighting.':mode==='challenge'?'Follow the arrow with a small head turn, then hold that position.':'')};})()`);
   const layout=await evaluate("(()=>{const d=document.getElementById('camera-dialog'),v=document.getElementById('face-video'),a=document.getElementById('camera-actions'),c=document.getElementById('close-camera');const box=d.getBoundingClientRect();return {scroll:d.scrollHeight-d.clientHeight,hscroll:d.scrollWidth-d.clientWidth,left:box.left,right:box.right,top:box.top,bottom:box.bottom,videoHeight:v.getBoundingClientRect().height,actionsBottom:a.getBoundingClientRect().bottom,closeTop:c.getBoundingClientRect().top,bodyLocked:document.documentElement.classList.contains('camera-open')}})()");
   assert(layout.scroll<=1 && layout.hscroll<=1,JSON.stringify({width,height,mode,layout}));assert(layout.left>=-1&&layout.right<=width+1&&layout.top>=-1&&layout.bottom<=height+1,JSON.stringify({width,height,mode,layout}));assert(layout.videoHeight>=70,JSON.stringify({width,height,mode,layout}));assert(layout.actionsBottom<=height+1&&layout.closeTop>=0);assert(layout.bodyLocked);
   if(width===390&&mode==='challenge'){const shot=await send('Page.captureScreenshot',{format:'png'});fs.writeFileSync('storage/camera-mobile.png',Buffer.from(shot.data,'base64'));}
  }
  await evaluate("document.getElementById('close-camera').click()");await wait("!document.documentElement.classList.contains('camera-open')");
 }
 assert.deepEqual(errors,[]);console.log('PASS: camera ready/challenge/error layouts fit without scroll at seven phone/tablet/desktop portrait and landscape sizes; preview and controls visible; background scroll restored; no runtime errors.');
 await evaluate("document.getElementById('logout-button').click()");await wait("!!document.getElementById('login-form')");ws.close();
})().catch(error=>{console.error(error);process.exit(1)});
