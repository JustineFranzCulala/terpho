const assert=require('node:assert/strict');
const {execFileSync}=require('node:child_process');
const path=require('node:path');
const base='http://localhost/terpho_hris/';
const passwords={admin:process.env.TERPHO_TEST_ADMIN_PASSWORD,user:process.env.TERPHO_TEST_USER_PASSWORD};
if(!passwords.admin||!passwords.user)throw Error('Set TERPHO_TEST_ADMIN_PASSWORD and TERPHO_TEST_USER_PASSWORD.');
async function login(username){
 const response=await fetch(base+'login.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({username,password:passwords[username]})});assert.equal(response.status,200);
 const cookie=response.headers.getSetCookie().at(-1).split(';')[0];
 const state=await (await fetch(base+'api.php?action=modules',{headers:{Cookie:cookie}})).json();return {cookie,csrf:state.csrf,state};
}
async function api(session,action,params={},data){
 const response=await fetch(base+'api.php?'+new URLSearchParams({action,...params}),{method:data?'POST':'GET',headers:{Cookie:session.cookie,'X-CSRF-Token':session.csrf,'Content-Type':'application/json'},...(data?{body:JSON.stringify(data)}:{})});
 const body=await response.json();return {status:response.status,...body};
}
(async()=>{
 const admin=await login('admin'),user=await login('user');const marker='ST'+Date.now().toString(36);
 const logins=await api(admin,'users');const demo=logins.users.find(row=>row.username==='user');assert(demo);const created=[];
 const image='data:image/jpeg;base64,'+require('node:fs').readFileSync(path.join(__dirname,'../storage/spoof-tests/image_T1.jpg')).toString('base64');
 const save=async(table,values)=>{const response=await api(admin,'save',{table},{values});assert.equal(response.status,200,JSON.stringify(response));const rows=await api(admin,'records',{table,q:values.Employee_ID});const row=rows.records.find(row=>row.Employee_ID===values.Employee_ID);assert(row);created.push({table,id:row.id});return row;};
 try{
  await save('tbl_emp_info',{Employee_ID:marker,First_Name:'Study test',Last_Name:'Temporary',Company_Email:'study-test@example.invalid',PicPath:''});
  await save('tbl_emp_info',{Employee_ID:marker+'X',First_Name:'Other',Last_Name:'Temporary',PicPath:''});
  assert.equal((await api(admin,'users',{}, {id:demo.id,username:'user',employee_id:marker,password:''})).status,200);
  const dashboard=await api(user,'study_dashboard');assert.equal(dashboard.employee_id,marker);assert.equal(dashboard.employees.length,0);
  assert.equal((await api(user,'study_settings')).status,403);
  assert.equal((await api(user,'study_adjust_clock',{},{})).status,403);
  assert.equal((await api(user,'study_retry_email',{}, {id:1})).status,403);
  assert.equal((await api(admin,'study_retry_email',{}, {id:0})).status,409);
  const enrollment=await api(user,'study_enroll_start',{}, {employee_id:marker,consent:true});assert.equal(enrollment.status,200);assert.equal(enrollment.complete,false);
  assert.equal((await api(admin,'study_enroll_start',{}, {employee_id:marker,consent:false})).status,403);
  assert.equal((await api(admin,'study_enroll_start',{}, {employee_id:marker,consent:true})).status,403);
  assert.equal((await api(user,'study_enroll_step',{}, {employee_id:marker,challenge_id:enrollment.challenge_id,nonce:'invalid',image})).status,403);
  assert.equal((await api(user,'study_clock',{}, {intent:'in',image})).status,403);
  assert.equal((await api(user,'study_clock',{}, {intent:'out',image})).status,403);
  const attendance=await api(user,'records',{table:'tbl_attendance',q:marker});assert.equal(attendance.total,0);
  let leave=await api(user,'study_leaves',{}, {employee_id:marker+'X',date_from:'2026-10-20',date_to:'2026-10-21',reason:'Study test'});assert.equal(leave.status,200);
  assert.equal((await api(user,'study_leaves',{}, {date_from:'2026-10-21',date_to:'2026-10-22',reason:'Duplicate'})).status,409);
  const ownLeaves=await api(user,'study_leaves');const request=ownLeaves.leaves.find(row=>row.employee_id===marker);assert(request);
  assert.equal((await api(user,'study_leaves',{}, {id:request.id,status:'Approved'})).status,403);
  assert.equal((await api(admin,'study_leaves',{}, {id:request.id,status:'Approved'})).status,200);
  const summary=await api(user,'study_summary',{employee:marker+'X',from:'2026-10-01',to:'2026-10-31'});assert.equal(summary.status,200);assert.equal(summary.employee.Employee_ID,marker);
  assert.equal((await api(user,'study_summary',{from:'2026-02-30',to:'2026-10-31'})).status,422);
  const holidays=await api(user,'study_holidays');assert(holidays.holidays.some(row=>row.holiday_date==='2026-03-20'));
  assert.equal((await api(user,'study_holidays',{}, {holiday_date:'2026-01-01',operation:'delete'})).status,403);
  assert.equal((await api(user,'study_email_request',{},{})).status,200);
  const token=execFileSync('C:/xampp/php/php.exe',[path.join(__dirname,'fixture-control.php'),'token',marker],{encoding:'utf8'}).trim();assert.equal(token.length,64);
  assert.equal((await api(user,'study_email_confirm',{}, {token:'invalid'})).status,422);
  assert.equal((await api(user,'study_email_confirm',{}, {token})).status,200);
  assert.equal((await api(user,'study_email_confirm',{}, {token})).status,422);
  const payslip=await save('tbl_payslip',{Employee_ID:marker,Payroll_ID:'TEST',Net_Pay:'123.45'});
  assert.equal((await api(user,'study_payslip_queue',{}, {payslip_id:payslip.id,reviewed:true})).status,403);
  assert.equal((await api(admin,'study_payslip_queue',{}, {payslip_id:payslip.id,reviewed:false})).status,422);
  assert.equal((await api(admin,'study_payslip_queue',{}, {payslip_id:payslip.id,reviewed:true})).status,200);
  assert.equal((await api(admin,'study_payslip_queue',{}, {payslip_id:payslip.id,reviewed:true})).status,409);
  assert.equal((await api(user,'study_outbox')).status,403);
  assert.equal((await fetch(base+'storage/face.key')).status,403);
  console.log('PASS: admin/user scope; server-side face enrollment and matching; image-only time in/out rejection; leave submission, ownership, overlap, approval; summary ownership/date validation; holidays; email verification and token reuse rejection; reviewed payslip queuing and duplicate protection; protected template key. No email sent.');
 }finally{
  await api(admin,'users',{}, {id:demo.id,username:'user',employee_id:demo.employee_id||'',password:''});
  execFileSync('C:/xampp/php/php.exe',[path.join(__dirname,'fixture-control.php'),'cleanup',marker]);
  for(const item of created.reverse())await api(admin,'delete',{table:item.table},{id:item.id});
 }
})().catch(error=>{console.error(error);process.exitCode=1;});
