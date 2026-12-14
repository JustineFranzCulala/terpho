const fs=require('node:fs'),path=require('node:path'),assert=require('node:assert/strict');
const fixture=JSON.parse(fs.readFileSync(path.join(__dirname,'../storage/anti-spoof-fixture.json'),'utf8'));
const base='http://localhost/terpho_hris/';
const sample=name=>'data:image/jpeg;base64,'+fs.readFileSync(path.join(__dirname,'../storage/spoof-tests/'+name)).toString('base64');
(async()=>{
 const response=await fetch(base+'login.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({username:fixture.username,password:fixture.password})});assert.equal(response.status,200);
 const cookie=response.headers.getSetCookie().at(-1).split(';')[0];const state=await(await fetch(base+'api.php?action=modules',{headers:{Cookie:cookie}})).json();
 const request=async(action,data)=>{const r=await fetch(base+'api.php?action='+action,{method:'POST',headers:{Cookie:cookie,'Content-Type':'application/json','X-CSRF-Token':state.csrf},body:JSON.stringify(data)});return {status:r.status,...await r.json()};};
 for(const intent of ['in','out']){
  const blocked=await request('study_clock',{intent,image:sample('image_T1.jpg')});assert.equal(blocked.status,403,JSON.stringify(blocked));
  assert.equal((await request('study_clock',{intent,ticket:'forged-ticket'})).status,403);
 }
 let start=await request('study_live_start',{intent:'in'});assert.equal(start.status,200,JSON.stringify(start));
 let step=await request('study_live_step',{challenge_id:start.challenge_id,nonce:start.nonce,image:sample('image_F1.jpg')});assert.equal(step.status,403,JSON.stringify(step));assert.match(step.message,/photo|screen/i);
 assert.equal((await request('study_live_step',{challenge_id:start.challenge_id,nonce:start.nonce,image:sample('image_T1.jpg')})).status,403);
 await new Promise(resolve=>setTimeout(resolve,3100));
 start=await request('study_live_start',{intent:'out'});assert.equal(start.status,200);
 step=await request('study_live_step',{challenge_id:start.challenge_id,nonce:start.nonce,image:sample('image_T1.jpg')});assert.equal(step.status,200,JSON.stringify(step));assert.equal(step.complete,false);
 assert.equal((await request('study_live_step',{challenge_id:step.challenge_id,nonce:step.nonce,image:sample('image_T1.jpg')})).status,403);
 await new Promise(resolve=>setTimeout(resolve,3100));
 start=await request('study_live_start',{intent:'in'});assert.equal(start.status,200);
 step=await request('study_live_step',{challenge_id:start.challenge_id,nonce:start.nonce,image:sample('image_T1.jpg')});assert.equal(step.status,200);
 assert.equal((await request('study_live_step',{challenge_id:start.challenge_id,nonce:start.nonce,image:sample('image_F2.jpg')})).status,403);
 const r=await fetch(base+'api.php?action=records&table=tbl_attendance',{headers:{Cookie:cookie}});const attendance=await r.json();assert.equal(attendance.total,0);
 console.log('PASS: both attendance actions reject old image-only requests and forged tickets; spoof sample blocked by real models; challenge invalidation, repeated-image rejection, nonce replay rejection; no attendance created.');
 await request('logout',{});
})().catch(error=>{console.error(error);process.exit(1)});
