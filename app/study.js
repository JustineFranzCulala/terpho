'use strict';
let studyState=null, studyStream=null, studyTick=null, studyAttendanceTick=null, overtimeNotified=false;
const pendingToken=new URLSearchParams(location.search).get('email_token');
if(pendingToken){sessionStorage.setItem('terpho-email-token',pendingToken);history.replaceState(null,'',location.pathname);}
function studyButton(text,handler){const button=document.createElement('button');button.className='secondary';button.append(window.hrIcon(window.hrIconForLabel(text)),document.createTextNode(text));button.onclick=()=>{generation++;handler();};return button;}
function studyEmployeeOptions(){
    return '<option value="">Select employee</option>'+studyState.employees.map(p=>{
        const id=p.Employee_ID==null?'':String(p.Employee_ID).trim();
        const valid=id!=='' && id.toLowerCase()!=='null' && studyState.employees.filter(other=>String(other.Employee_ID??'').trim()===id).length===1;
        const name=[p.Last_Name,p.First_Name].filter(Boolean).join(', ');
        return '<option value="'+escapeHtml(valid?id:'')+'"'+(valid?'':' disabled')+'>'+escapeHtml(name+(valid?' ('+id+')':' ? fix missing or duplicate Employee ID in Employee records'))+'</option>';
    }).join('');
}
function studyStart(title,description=''){
    generation++;current=null;renderNav();content.innerHTML='<section class="dashboard-intro"><div class="eyebrow">TERPHO INTERNATIONAL, INC.</div><h1>'+escapeHtml(title)+'</h1><p>'+escapeHtml(description)+'</p></section><div id="study-panel"></div>';
    return document.getElementById('study-panel');
}
function studyTable(columns,rows){return '<div class="table-scroll"><table><thead><tr>'+columns.map(c=>'<th>'+escapeHtml(c)+'</th>').join('')+'</tr></thead><tbody>'+rows.map(row=>'<tr>'+row.map(value=>'<td>'+escapeHtml(value)+'</td>').join('')+'</tr>').join('')+'</tbody></table></div>'+(rows.length?'':'<p>No records yet.</p>');}
function studyNav(){
    if(document.getElementById('study-nav'))return;
    const nav=document.createElement('nav');nav.id='study-nav';nav.setAttribute('aria-label','HR workflows');
    nav.append(studyButton('Overview',renderStudyDashboard));
    if(isAdmin){
        nav.append(studyButton('Employee records',()=>{current=modules.find(m=>m.table==='tbl_emp_info');page=1;query='';renderNav();loadModule();}));
        nav.append(studyButton('Attendance summary',studyAttendance),studyButton('Face management',studyEnroll),studyButton('Leave review',studyLeaves),studyButton('Holiday calendar',studyHolidays),studyButton('Work schedule',studySchedule),studyButton('Payslip distribution',studyPayslips),studyButton('Email delivery',studyEmail));
    }else{
        nav.append(studyButton('Face enrollment',studyEnroll),studyButton('Time in / time out',()=>studyCamera('clock')),studyButton('My attendance summary',studyAttendance),studyButton('Leave notice',studyLeaves),studyButton('Holiday calendar',studyHolidays));
    }
    const sidebar=document.querySelector('.sidebar');
    const details=document.createElement('details');const summary=document.createElement('summary');summary.textContent=isAdmin?'Other HR records':'My records';details.append(summary);
    const filter=document.getElementById('module-filter');details.append(sidebar.querySelector('label[for="module-filter"]'),filter,document.getElementById('module-nav'));sidebar.append(details);sidebar.prepend(nav);
}
async function renderStudyDashboard(){
    const token=++generation;
    content.textContent='Loading HR workspace...';
    try{
        const data=await request('study_dashboard');if(token!==generation)return;studyState=data;studyNav();
        const panel=studyStart(isAdmin?'HR operations overview':'My employee workspace',isAdmin?'Attendance monitoring and reviewed payslip distribution.':'Record attendance, notify HR about leave, and view your own records.');
        panel.innerHTML='<div class="server-clock"><span class="eyebrow">PHILIPPINE SERVER TIME</span><strong id="server-clock"></strong></div><div class="module-grid" id="study-cards"></div><section class="module"><h2>Attendance status</h2><p id="employee-state"></p><div id="status-actions" class="workflow-actions"></div></section>';
        clearInterval(studyTick);const start=performance.now(),time=Date.parse(data.server_time);const tick=()=>{const clock=document.getElementById('server-clock');if(clock)clock.textContent=new Intl.DateTimeFormat('en-PH',{timeZone:'Asia/Manila',dateStyle:'full',timeStyle:'medium'}).format(time+performance.now()-start);};tick();studyTick=setInterval(tick,1000);
        panel.querySelector('.server-clock .eyebrow').textContent=data.clock_source.synced?'PHILIPPINE INTERNET TIME':'SERVER TIME - INTERNET SYNC UNAVAILABLE';
        const actions=isAdmin?[
            ['Attendance monitoring','Review present, absent, late, and leave totals.',studyAttendance],['Payroll distribution','Review HR-entered payslips and queue individual emails.',studyPayslips]
        ]:[['Face attendance','Verify your enrolled face and record time in or time out.',()=>studyCamera('clock')],['Leave notice','Tell HR the dates you will be on leave.',studyLeaves],['My payslips','View the payslip records prepared by HR.',()=>{current=modules.find(m=>m.table==='tbl_payslip');page=1;query='';renderNav();loadModule();}]];
        if(!isAdmin && !data.face_enrolled)actions.unshift(['Enroll your face','Enroll your own face with consent before using face attendance.',studyEnroll]);
        const cards=document.getElementById('study-cards');actions.forEach(([title,description,handler])=>{const card=document.createElement('article');card.className='module';const icon=document.createElement('span');icon.className='module-icon';icon.append(window.hrIcon(window.hrIconForLabel(title)));card.append(icon);card.insertAdjacentHTML('beforeend','<h2>'+escapeHtml(title)+'</h2><p>'+escapeHtml(description)+'</p>');card.append(studyButton('Open',handler));cards.append(card);});
        const status=document.getElementById('employee-state');
        if(isAdmin){status.textContent=data.employees.length+' employee profile(s). '+(data.settings.shift_start?'Work schedule configured.':'Set the work schedule before interpreting lateness or absence totals.');}
        else{
            status.textContent=data.employee_id?('Employee ID: '+data.employee_id+'. Face: '+(data.face_enrolled?'enrolled':'not enrolled')+'. '+(data.clock?('Time in: '+data.clock.time_in+'. Time out: '+(data.clock.time_out||'not yet recorded')+'. '):'No time in recorded today. ')):'Ask HR to link your login to your Employee ID first.';
            if('Notification' in window && Notification.permission==='default'){
                const notificationButton=studyButton('Enable overtime notifications',async()=>{
                    const permission=await Notification.requestPermission();
                    if(permission==='granted')notify('Overtime notifications enabled.');
                    else notify('Browser overtime notifications were not enabled. The HRIS notification bell will still alert you.','error');
                });
                document.getElementById('status-actions').append(notificationButton);
            }
            clearInterval(studyAttendanceTick);
            if(data.clock && !data.clock.time_out){
                const timer=document.createElement('div');
                timer.id='attendance-timer';
                timer.className='module';
                timer.innerHTML='<div class="eyebrow">LIVE WORK TIMER</div><strong id="regular-timer">Calculating...</strong><p id="overtime-timer"></p>';
                document.getElementById('status-actions').before(timer);
                const parts=data.clock.time_in.match(/^(\d{4})-(\d{2})-(\d{2}) (\d{2}):(\d{2}):(\d{2})$/);
                let timeInMs=0;
                if(parts)timeInMs=Date.UTC(+parts[1],+parts[2]-1,+parts[3],+parts[4],+parts[5],+parts[6])-8*60*60*1000;
                overtimeNotified=false;
                const formatSeconds=seconds=>{
                    seconds=Math.max(0,Math.floor(seconds));
                    const hours=Math.floor(seconds/3600),minutes=Math.floor((seconds%3600)/60),secs=seconds%60;
                    return [hours,minutes,secs].map(value=>String(value).padStart(2,'0')).join(':');
                };
                const studyNow=performance.now();
                const updateAttendanceTimer=()=>{
                    if(!timeInMs)return;
                    const currentElapsed=Math.max(0,(Date.parse(data.server_time)+(performance.now()-studyNow))/1000-(timeInMs/1000));
                    const regular=Math.min(currentElapsed,8*3600),overtime=Math.max(0,currentElapsed-8*3600);
                    const regularTimer=document.getElementById('regular-timer'),overtimeTimer=document.getElementById('overtime-timer');
                    if(!regularTimer||!overtimeTimer)return;
                    if(overtime>0){
                        regularTimer.textContent='Regular work: 08:00:00';
                        overtimeTimer.textContent='Overtime: '+formatSeconds(overtime)+' — 8 hours completed.';
                        overtimeTimer.className='overtime-active';
                        if(!overtimeNotified){
                            overtimeNotified=true;
                            const overtimeMessage='You have already completed 8 hours. Overtime timer started.';
                            notify(overtimeMessage);
                            if('Notification' in window && Notification.permission==='granted'){
                                new Notification('Overtime started',{body:overtimeMessage,tag:'terpho-overtime-'+data.employee_id});
                            }
                            request('study_overtime_notice',{data:{clock_id:data.clock.id,attendance_id:data.clock.attendance_id}}).catch(()=>{});
                        }
                    }else{
                        regularTimer.textContent='Regular work elapsed: '+formatSeconds(regular);
                        overtimeTimer.textContent='Remaining until 8 hours: '+formatSeconds(8*3600-regular);
                        overtimeTimer.className='';
                    }
                };
                updateAttendanceTimer();
                studyAttendanceTick=setInterval(updateAttendanceTimer,1000);
            }
        }
        const emailToken=sessionStorage.getItem('terpho-email-token');
        if(emailToken && !isAdmin){try{const result=await request('study_email_confirm',{data:{token:emailToken}});sessionStorage.removeItem('terpho-email-token');notify(result.message);}catch(error){notify(error.message,'error');}}
    }catch(error){if(token===generation)content.textContent=error.message;}
}
async function studyAttendance(){
    const panel=studyStart('Attendance summary','Totals use configured workdays, approved leave, and non-working holidays. Upcoming approved leave is included; future days are not counted absent.');
    const summaryMonth=studyState.server_time.slice(0,7);
    const summaryMonthEnd=new Date(Date.UTC(Number(summaryMonth.slice(0,4)),Number(summaryMonth.slice(5,7)),0)).toISOString().slice(0,10);
    panel.innerHTML='<form id="summary-form" class="module"><div class="record-fields">'+(isAdmin?'<div><label for="summary-employee">Employee</label><select id="summary-employee" name="employee" required>'+studyEmployeeOptions()+'</select></div>':'')+'<div><label for="summary-from">From</label><input id="summary-from" type="date" name="from" value="'+summaryMonth+'-01" required></div><div><label for="summary-to">To</label><input id="summary-to" type="date" name="to" value="'+summaryMonthEnd+'" required></div></div><button class="open-button">View totals</button></form><div id="summary-result" aria-live="polite"></div>';
    const form=document.getElementById('summary-form');
    form.onsubmit=async event=>{event.preventDefault();const result=document.getElementById('summary-result');result.textContent='Loading totals...';try{const data=await request('study_summary',{params:Object.fromEntries(new FormData(form))});result.innerHTML='<div class="stat-grid">'+Object.entries(data.summary).map(([key,value])=>'<article class="module"><span>'+escapeHtml(label(key))+'</span><strong>'+escapeHtml(value===null?'Set schedule':value)+'</strong></article>').join('')+'</div><p>Present and late are distinct dates; late is a subset of present. Incomplete counts attendance entries without time out. No salary is calculated.</p>';if(isAdmin && data.open_clock)studyCorrection(result,data);}catch(error){result.textContent=error.message;}};
    if(!isAdmin)form.requestSubmit();
}
async function studySchedule(){
    const panel=studyStart('Work schedule','Set the actual company shift before using lateness and absence totals. Timestamps come from the server.');
    const settings=studyState.settings;
    panel.innerHTML='<form id="schedule-form" class="module"><div class="record-fields"><div><label for="shift-start">Shift start</label><input id="shift-start" type="time" name="shift_start" value="'+escapeHtml(settings.shift_start)+'" required></div><div><label for="shift-end">Shift end</label><input id="shift-end" type="time" name="shift_end" value="'+escapeHtml(settings.shift_end)+'" required></div><div><label for="workdays">Workdays (1=Mon, 7=Sun)</label><input id="workdays" name="workdays" value="'+escapeHtml(settings.workdays)+'" placeholder="1,2,3,4,5" required></div><div><label for="grace">Grace period in minutes</label><input id="grace" name="grace_minutes" type="number" min="0" max="120" value="'+escapeHtml(settings.grace_minutes)+'" required></div></div><button class="open-button">Save schedule</button><p id="schedule-message" role="status"></p></form>';
    document.getElementById('schedule-form').onsubmit=async event=>{event.preventDefault();try{const values=Object.fromEntries(new FormData(event.target));const result=await request('study_settings',{data:values});Object.assign(studyState.settings,values);document.getElementById('schedule-message').textContent=result.message;}catch(error){document.getElementById('schedule-message').textContent=error.message;}};
}
async function studyLeaves(){
    const panel=studyStart(isAdmin?'Leave review':'Leave notice','Approved leave is excluded from absence totals.');const token=generation;
    try{
        const data=await request('study_leaves');if(token!==generation)return;
        panel.innerHTML=(!isAdmin?'<form id="leave-notice" class="module"><div class="record-fields"><div><label for="leave-from">From</label><input id="leave-from" name="date_from" type="date" required></div><div><label for="leave-to">To</label><input id="leave-to" name="date_to" type="date" required></div></div><label for="leave-reason">Reason</label><textarea id="leave-reason" name="reason" maxlength="3000" required></textarea><button class="open-button">Submit leave notice</button><p id="leave-message" role="alert"></p></form>':'');
        const table=document.createElement('div');table.className='table-scroll';
        const grid=document.createElement('table'),caption=document.createElement('caption'),head=document.createElement('thead'),headerRow=document.createElement('tr'),body=document.createElement('tbody');
        caption.textContent='Leave notices';
        ['ID','Employee','From','To','Reason','Status',...(isAdmin?['Actions']:[])].forEach(title=>{const cell=document.createElement('th');cell.scope='col';cell.textContent=title;headerRow.append(cell);});
        head.append(headerRow);grid.append(caption,head,body);table.append(grid);panel.append(table);
        data.leaves.forEach(row=>{
            const tr=document.createElement('tr');
            [row.id,row.employee_id,row.date_from,row.date_to,row.reason,row.status].forEach(value=>{const cell=document.createElement('td');cell.textContent=String(value??'');tr.append(cell);});
            if(isAdmin){
                const actions=document.createElement('td');actions.className='leave-review-actions';
                if(row.status==='Pending'){
                    const accept=document.createElement('button'),reject=document.createElement('button');
                    accept.type=reject.type='button';accept.className='secondary leave-accept';reject.className='secondary leave-reject';
                    accept.textContent='Accept';reject.textContent='Reject';
                    accept.setAttribute('aria-label','Accept leave notice #'+row.id);reject.setAttribute('aria-label','Reject leave notice #'+row.id);
                    const decide=async(status,button)=>{
                        const buttons=[accept,reject];buttons.forEach(item=>item.disabled=true);
                        try{const result=await request('study_leaves',{data:{id:row.id,status}});notify(result.message);await studyLeaves();}
                        catch(error){notify(error.message,'error');if(button.isConnected)buttons.forEach(item=>item.disabled=false);}
                    };
                    accept.onclick=()=>decide('Approved',accept);reject.onclick=()=>decide('Rejected',reject);
                    actions.append(accept,reject);
                }else actions.textContent='Reviewed';
                tr.append(actions);
            }
            body.append(tr);
        });
        if(!data.leaves.length){const tr=document.createElement('tr'),cell=document.createElement('td');cell.colSpan=isAdmin?7:6;cell.textContent='No leave notices yet.';tr.append(cell);body.append(tr);}
        if(!isAdmin)document.getElementById('leave-notice').onsubmit=async event=>{event.preventDefault();const button=event.target.querySelector('button');button.disabled=true;try{const result=await request('study_leaves',{data:Object.fromEntries(new FormData(event.target))});notify(result.message);await studyLeaves();}catch(error){document.getElementById('leave-message').textContent=error.message;button.disabled=false;}};
    }catch(error){panel.textContent=error.message;}
}
async function studyHolidays(){
    const panel=studyStart('Holiday calendar','National holidays and company holidays used by the attendance summary. HR can add local and special dates.');const token=generation;
    try{
        const data=await request('study_holidays');if(token!==generation)return;
        panel.innerHTML=(isAdmin?'<form id="holiday-form" class="module"><div class="record-fields"><div><label for="holiday-date">Date</label><input id="holiday-date" name="holiday_date" type="date" required></div><div><label for="holiday-name">Holiday name</label><input id="holiday-name" name="name" maxlength="150" required></div><div><label for="holiday-kind">Type</label><select id="holiday-kind" name="kind"><option value="regular">Regular holiday</option><option value="special_nonworking">Special non-working</option><option value="special_working">Special working</option><option value="company">Company holiday</option></select></div><div><label for="holiday-source">Source / proclamation</label><input id="holiday-source" name="source"></div></div><button class="open-button">Save holiday</button></form>':'')+studyTable(['Date','Holiday','Type','Source'],data.holidays.map(row=>[row.holiday_date,row.name,label(row.kind),row.source]));
        if(isAdmin){document.getElementById('holiday-form').onsubmit=async event=>{event.preventDefault();try{await request('study_holidays',{data:Object.fromEntries(new FormData(event.target))});await studyHolidays();}catch(error){notify(error.message,'error');}};const deleteBox=document.createElement('div');deleteBox.className='workflow-actions';deleteBox.innerHTML='<label>Remove a calendar date <input type="date" id="remove-holiday-date"></label>';deleteBox.append(studyButton('Remove date',async()=>{const date=document.getElementById('remove-holiday-date').value;if(!date||!confirm('Remove holiday on '+date+'?'))return;try{await request('study_holidays',{data:{operation:'delete',holiday_date:date}});await studyHolidays();}catch(error){notify(error.message,'error');}}));panel.append(deleteBox);}
    }catch(error){panel.textContent=error.message;}
}
async function studyEnroll(){
    const panel=studyStart(isAdmin?'Face management':'Face enrollment',isAdmin?'Employees enroll their own faces. HR can remove a face template when a replacement is needed.':'Enroll your own face for attendance. Only an encrypted face template is retained.');
    const token=generation;
    panel.textContent='Loading your employee profile...';
    try{
        const data=await request('study_dashboard');
        if(token!==generation)return;
        studyState=data;
        if(isAdmin){panel.innerHTML='<section class="module"><p class="enrollment-help">Employees enroll from their own accounts. Select an employee below and remove the existing template only when a replacement or removal is needed.</p><label for="face-employee">Employee</label><select id="face-employee">'+studyEmployeeOptions()+'</select><div id="enroll-actions" class="workflow-actions"></div></section>';}
        else if(!data.employee_id){panel.innerHTML='<section class="module"><p class="enrollment-help">Your login is not linked to an employee profile yet. Ask HR to link your account, then return here to enroll your face.</p></section>';return;}
        else if(data.face_enrolled){panel.innerHTML='<section class="module"><p class="enrollment-help">Your face is already enrolled for attendance. Ask HR if you need the enrollment removed before enrolling again.</p></section>';return;}
        else panel.innerHTML='<section class="module"><p class="enrollment-help">This enrolls the employee profile linked to your signed-in account. Make sure you are the employee named on that profile. Only an encrypted face template is retained.</p><label class="check-label"><input id="face-consent" type="checkbox"> I agree to face enrollment for attendance.</label><div id="enroll-actions" class="workflow-actions"></div></section>';
        const actions=document.getElementById('enroll-actions');
        if(isAdmin)actions.append(studyButton('Remove face enrollment',async()=>{const employee=document.getElementById('face-employee').value;if(!employee||!confirm('Remove this employee face template?'))return;try{const result=await request('study_face_delete',{data:{employee_id:employee}});notify(result.message);}catch(error){notify(error.message,'error');}}));
        else actions.append(studyButton('Open camera and enroll',()=>{if(!document.getElementById('face-consent').checked){notify('Confirm your consent before opening the camera.');document.getElementById('face-consent').focus();return;}studyCamera('enroll');}));
    }catch(error){if(token===generation)panel.textContent='Unable to load your employee profile: '+error.message;}
}
async function studyCamera(mode,employee=''){
    if(!navigator.mediaDevices?.getUserMedia){notify('Camera access requires localhost or HTTPS and a supported browser.');return;}
    let dialog=document.getElementById('camera-dialog');
    if(!dialog){dialog=document.createElement('dialog');dialog.id='camera-dialog';document.body.append(dialog);}
    dialog.innerHTML='<div class="camera-heading"><h2 id="camera-title">'+ (mode==='enroll'?'Enroll your face':'Face attendance')+'</h2><button id="close-camera" class="secondary" aria-label="Close camera">Close</button></div><p class="camera-hint">Mirrored preview. Keep both eyes visible and make small, slow head turns.</p><div class="camera-instruction" id="camera-instruction" hidden><span id="camera-step"></span><strong id="camera-direction"></strong><span id="camera-prompt"></span><div class="camera-progress" id="camera-progress" aria-label="Verification progress"></div></div><div class="camera-preview" data-turn="front"><video id="face-video" autoplay muted playsinline></video><div class="face-guide" aria-hidden="true"><span class="face-guide-arrow"></span></div><span class="camera-live-badge">LIVE CAMERA</span></div><p id="camera-message" role="status"></p><div id="camera-actions" class="workflow-actions"></div>';
    dialog.setAttribute('aria-labelledby','camera-title');
    const scrollY=window.scrollY;
    const stop=()=>{studyStream?.getTracks().forEach(track=>track.stop());studyStream=null;};
    dialog.onclose=()=>{stop();document.documentElement.classList.remove('camera-open');document.body.style.top='';window.scrollTo(0,scrollY);};
    document.body.style.top='-'+scrollY+'px';document.documentElement.classList.add('camera-open');
    document.getElementById('close-camera').onclick=()=>dialog.close();dialog.showModal();
    try{const stream=await navigator.mediaDevices.getUserMedia({video:{width:{ideal:640},height:{ideal:480},facingMode:'user'},audio:false});if(!dialog.open){stream.getTracks().forEach(track=>track.stop());return;}studyStream=stream;document.getElementById('face-video').srcObject=stream;}
    catch(error){document.getElementById('camera-message').textContent='Camera unavailable. Allow camera permission and check that another app is not using it.';return;}
    const capture=async intent=>{
        const message=document.getElementById('camera-message'),video=document.getElementById('face-video');
        if(!video.videoWidth){message.textContent='Wait for the camera image.';return;}
        const buttons=[...document.getElementById('camera-actions').querySelectorAll('button')];buttons.forEach(b=>b.disabled=true);message.textContent='Verifying face on the server...';
        const canvas=document.createElement('canvas');canvas.width=640;canvas.height=Math.round(640*video.videoHeight/video.videoWidth);canvas.getContext('2d').drawImage(video,0,0,canvas.width,canvas.height);
        try{
            let result;
            {
                const enrolling=mode==='enroll';
                let challenge=await request(enrolling?'study_enroll_start':'study_live_start',{data:{intent,employee_id:employee,consent:enrolling}});
                const instruction=document.getElementById('camera-instruction');instruction.hidden=false;dialog.dataset.scanning='true';
                for(let frame=0;frame<36;frame++){
                    if(!dialog.open)throw new Error('Camera check cancelled.');
                    dialog.querySelector('.camera-preview').dataset.turn=challenge.turn;
                    document.getElementById('camera-step').textContent='Step '+(challenge.phase+1)+' of '+challenge.steps;
                    document.getElementById('camera-direction').textContent=challenge.turn==='left'?'\u2190 YOUR LEFT':challenge.turn==='right'?'YOUR RIGHT \u2192':'LOOK STRAIGHT';
                    document.getElementById('camera-prompt').textContent=challenge.prompt;
                    document.getElementById('camera-progress').innerHTML=Array.from({length:challenge.steps},(_,step)=>'<span class="'+(step<challenge.phase?'done':step===challenge.phase?'current':'')+'"></span>').join('');
                    message.textContent=challenge.retry_message||(challenge.held?'Position found. Keep still.':challenge.phase===1?'Follow the arrow with a small head turn, then hold that position.':'Look straight at the camera and hold still.');
                    await new Promise(resolve=>setTimeout(resolve,650));
                    if(!dialog.open)throw new Error('Camera check cancelled.');
                    canvas.getContext('2d').drawImage(video,0,0,canvas.width,canvas.height);
                    challenge=await request(enrolling?'study_enroll_step':'study_live_step',{data:{employee_id:employee,challenge_id:challenge.challenge_id,nonce:challenge.nonce,image:canvas.toDataURL('image/jpeg',0.8)}});
                    if(challenge.complete){if(!dialog.open)throw new Error('Camera check cancelled.');result=enrolling?challenge:await request('study_clock',{data:{intent,ticket:challenge.ticket}});break;}
                }
                if(!result)throw new Error('Movement was not confirmed. Start again and follow the camera prompts.');
            }
            notify(result.message);dialog.close();if(mode==='enroll')await studyEnroll();else await renderStudyDashboard();
        }
        catch(error){document.getElementById('camera-instruction').hidden=true;message.textContent=error.message;}finally{delete dialog.dataset.scanning;dialog.querySelector('.camera-preview').dataset.turn='front';buttons.forEach(b=>b.disabled=false);}
    };
    const actions=document.getElementById('camera-actions');if(mode==='enroll')actions.append(studyButton('Start face enrollment',()=>capture('enroll')));else actions.append(studyButton('Time in',()=>capture('in')),studyButton('Time out',()=>capture('out')));
}
async function studyPayslips(){
    const panel=studyStart('Payslip distribution','HR enters and reviews salary amounts. Email is sent individually to the address saved in the employee profile. Email verification is not required.');
    panel.innerHTML='<section class="module"><p>Enter the payslip record ID, review the amounts, then send it directly to the employee with one click.</p><div id="pay-actions" class="workflow-actions"></div><form id="payslip-send"><label for="payslip-id">Payslip record ID</label><input id="payslip-id" name="payslip_id" type="number" min="1" required><label class="check-label"><input name="reviewed" type="checkbox" required> I have reviewed this payslip and approve its distribution.</label><button class="open-button">Review and send payslip email</button><p id="payslip-message" role="status"></p></form></section>';
    document.getElementById('pay-actions').append(
        studyButton('Open payslip records',()=>{current=modules.find(m=>m.table==='tbl_payslip');page=1;query='';renderNav();loadModule();}),
        studyButton('Send Gmail payslips to all employees',async()=>{
            if(!confirm('Send Gmail payslip emails and portal notifications to employees with linked accounts and valid employee emails?'))return;
            try{const result=await request('distribute_all_payslips',{data:{}});notify(result.message);}
            catch(error){notify(error.message,'error');}
        }),
        studyButton('Email delivery status',studyEmail)
    );
    document.getElementById('payslip-send').onsubmit=async event=>{event.preventDefault();const button=event.target.querySelector('button');button.disabled=true;try{const result=await request('study_payslip_queue',{data:Object.fromEntries(new FormData(event.target))});document.getElementById('payslip-message').textContent=result.message;}catch(error){document.getElementById('payslip-message').textContent=error.message;}finally{button.disabled=false;}};
}
async function studyEmail(){
    const panel=studyStart('Email delivery','Configure a sender and the application URL employees can reach. Queued messages are not marked sent until SMTP accepts them.');const token=generation;
    try{
        const [outbox,smtp]=await Promise.all([request('study_outbox'),request('study_smtp')]);if(token!==generation)return;
        const config=smtp.config;
        panel.innerHTML='<section class="module"><h2>SMTP settings</h2><form id="smtp-form"><div class="record-fields">'+[['host','SMTP host','text'],['port','Port (465 or 587)','number'],['sender','Sender email','email'],['username','SMTP username','text'],['password','SMTP password (blank keeps existing)','password'],['base_url','Application URL','url']].map(([name,title,type])=>'<div><label for="smtp-'+name+'">'+title+'</label><input id="smtp-'+name+'" name="'+name+'" type="'+type+'" value="'+escapeHtml(name==='password'?'':config[name]??(name==='port'?'587':name==='base_url'?location.origin+location.pathname.replace(/\/[^/]*$/,''):''))+'" '+(['host','port','sender','base_url'].includes(name)?'required':'')+' autocomplete="'+(name==='password'?'new-password':'off')+'"></div>').join('')+'<div><label for="smtp-encryption">Connection</label><select id="smtp-encryption" name="encryption"><option value="starttls">STARTTLS (587)</option><option value="ssl">TLS (465)</option></select></div></div><button class="open-button">Save email settings</button><p id="smtp-message" role="status"></p></form></section><section class="module"><h2>Verify employee email</h2><label for="verify-employee">Employee</label><select id="verify-employee">'+studyEmployeeOptions()+'</select><div class="workflow-actions" id="email-actions"></div></section><h2>Outbox</h2>'+studyTable(['ID','Employee','Recipient','Subject','Status','Error'],outbox.messages.map(row=>[row.id,row.employee_id,row.recipient,row.subject,row.status,row.last_error]));
        document.getElementById('smtp-encryption').value=config.encryption||'starttls';
        const failed=outbox.messages.filter(row=>row.status==='Failed');
        if(failed.length){const retries=document.createElement('div');retries.className='workflow-actions';failed.forEach(row=>retries.append(studyButton('Retry email #'+row.id,async()=>{try{const result=await request('study_retry_email',{data:{id:row.id}});notify(result.message);await studyEmail();}catch(error){notify(error.message,'error');}})));panel.append(retries);}
        document.getElementById('smtp-form').onsubmit=async event=>{event.preventDefault();try{const result=await request('study_smtp',{data:Object.fromEntries(new FormData(event.target))});document.getElementById('smtp-message').textContent=result.message;}catch(error){document.getElementById('smtp-message').textContent=error.message;}};
        document.getElementById('email-actions').append(studyButton('Queue verification email',async()=>{const employee=document.getElementById('verify-employee').value;if(!employee){notify('Select an employee.','error');return;}try{const result=await request('study_email_request',{data:{employee_id:employee}});notify(result.message);}catch(error){notify(error.message,'error');}}),studyButton('Send next queued email',async()=>{if(!confirm('Send the next queued email using the configured SMTP sender?'))return;try{const result=await request('study_dispatch',{data:{}});notify(result.message);await studyEmail();}catch(error){notify(error.message,'error');}}));
    }catch(error){panel.textContent=error.message;}
}
window.renderStudyDashboard=renderStudyDashboard;
function studyCorrection(holder,data){
    const form=document.createElement('form');form.className='module';
    form.innerHTML='<h2>Open attendance entry</h2><p>Time in: '+escapeHtml(data.open_clock.time_in)+'</p><label for="correction-time">Correct time out (Philippine time)</label><input id="correction-time" type="datetime-local" name="time_out" required><label for="correction-reason">Reason for HR correction</label><textarea id="correction-reason" name="reason" maxlength="1000" required></textarea><button class="open-button">Save attendance correction</button><p role="status"></p>';
    form.onsubmit=async event=>{event.preventDefault();const button=form.querySelector('button');button.disabled=true;try{const result=await request('study_adjust_clock',{data:{...Object.fromEntries(new FormData(form)),id:data.open_clock.id,employee_id:data.employee.Employee_ID}});notify(result.message);document.getElementById('summary-form').requestSubmit();}catch(error){form.querySelector('[role="status"]').textContent=error.message;button.disabled=false;}};holder.append(form);
}
window.addEventListener('pagehide',()=>studyStream?.getTracks().forEach(track=>track.stop()));
