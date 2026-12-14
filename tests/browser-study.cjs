const fs=require('node:fs');const assert=require('node:assert/strict');
(async()=>{
 const pages=await(await fetch('http://localhost:9223/json/list')).json();const page=pages.find(p=>p.type==='page');
 const socket=new WebSocket(page.webSocketDebuggerUrl);await new Promise((resolve,reject)=>{socket.onopen=resolve;socket.onerror=reject;});
 let serial=0;const pending=new Map(),errors=[];
 socket.onmessage=event=>{const message=JSON.parse(event.data);if(message.id){const waiter=pending.get(message.id);pending.delete(message.id);message.error?waiter.reject(message.error):waiter.resolve(message.result);}else if(message.method==='Runtime.exceptionThrown')errors.push(message.params.exceptionDetails.text+': '+message.params.exceptionDetails.exception?.description);};
 const send=(method,params={})=>new Promise((resolve,reject)=>{const id=++serial;pending.set(id,{resolve,reject});socket.send(JSON.stringify({id,method,params}));});
 const evaluate=async expression=>{const result=await send('Runtime.evaluate',{expression,awaitPromise:true,returnByValue:true});if(result.exceptionDetails)throw Error(result.exceptionDetails.exception?.description);return result.result?.value;};
 const wait=async expression=>{for(let i=0;i<70;i++){if(await evaluate(expression))return;await new Promise(r=>setTimeout(r,100));}throw Error('Timeout waiting for '+expression);};
 await send('Runtime.enable');await send('Page.enable');
 const login=async(username,password)=>{
  await send('Page.navigate',{url:'http://localhost/terpho_hris/index.html'});await wait("!!document.getElementById('login-form')");
  await evaluate(`document.getElementById('username').value=${JSON.stringify(username)};document.getElementById('password').value=${JSON.stringify(password)};document.getElementById('login-form').requestSubmit()`);
  await wait("!!document.getElementById('study-cards')");
 };
 await login('admin',process.env.TERPHO_TEST_ADMIN_PASSWORD);
 assert(await evaluate("document.querySelector('h1').textContent.includes('HR operations')"));
 for(const [functionName,ready] of [['studyAttendance',"!!document.getElementById('summary-form')"],['studySchedule',"!!document.getElementById('schedule-form')"],['studyLeaves',"document.querySelector('h1').textContent==='Leave review' && !!document.querySelector('#study-panel table')"],['studyHolidays',"!!document.getElementById('holiday-form')"],['studyPayslips',"!!document.getElementById('payslip-send')"],['studyEmail',"!!document.getElementById('smtp-form')"],['studyEnroll',"!!document.getElementById('face-employee')"]]){await evaluate(functionName+'()');await wait(ready);}
 assert(await evaluate("![...document.querySelectorAll('#study-nav button')].some(b=>b.textContent==='Face enrollment')"));
 assert(await evaluate("[...document.querySelectorAll('#study-nav button')].some(b=>b.textContent==='Face management')"));
 await evaluate('renderStudyDashboard()');await wait("!!document.getElementById('study-cards')");
 await send('Emulation.setDeviceMetricsOverride',{width:1440,height:1000,deviceScaleFactor:1,mobile:false});
 let shot=await send('Page.captureScreenshot',{format:'png',captureBeyondViewport:true});fs.writeFileSync('storage/dashboard-desktop.png',Buffer.from(shot.data,'base64'));
 await send('Emulation.setDeviceMetricsOverride',{width:390,height:844,deviceScaleFactor:1,mobile:true});
 assert(await evaluate('document.documentElement.scrollWidth <= 391'));
 shot=await send('Page.captureScreenshot',{format:'png',captureBeyondViewport:true});fs.writeFileSync('storage/dashboard-mobile.png',Buffer.from(shot.data,'base64'));
 await evaluate("document.getElementById('logout-button').click()");await wait("!!document.getElementById('login-form')");
 await login('user',process.env.TERPHO_TEST_USER_PASSWORD);
 assert(await evaluate("document.querySelector('h1').textContent==='My employee workspace'"));
 assert(await evaluate("[...document.querySelectorAll('#study-nav button')].some(b=>b.textContent==='Face enrollment')"));
 assert(await evaluate("![...document.querySelectorAll('#study-nav button')].some(b=>b.textContent==='Face management')"));
 await evaluate('studyEnroll()');await wait("document.querySelector('h1').textContent==='Face enrollment' && !!document.querySelector('#study-panel .module')");
 assert(await evaluate("![...document.querySelectorAll('.header-actions button')].some(b=>b.textContent==='User logins')"));
 await evaluate('studyLeaves()');await wait("!!document.getElementById('leave-notice')");
 await evaluate('studyHolidays()');await wait("!!document.querySelector('#study-panel table')");assert(await evaluate("!document.getElementById('holiday-form')"));
 await evaluate('renderStudyDashboard()');await wait("!!document.getElementById('study-cards')");
 assert.deepEqual(errors,[]);console.log('PASS: Chrome admin and user login, study dashboards, all admin workflow screens, user leave/calendar, mobile width, no JavaScript runtime errors.');
 await evaluate("document.getElementById('logout-button').click()");await wait("!!document.getElementById('login-form')");socket.close();
})().catch(error=>{console.error(error);process.exit(1)});
