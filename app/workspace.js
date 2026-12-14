'use strict';
let modules=[], csrf='', current=null, page=1, query='', records=[], fields=[], primary=null, editing=null, generation=0;
let isAdmin=false, employeeLinked=false;
let notificationPollTimer=null, notificationPollInFlight=false;
let notificationItems=[], unreadNotificationCount=0;
const content=document.getElementById('workspace-content');
const mobileNavigation=window.matchMedia('(max-width: 800px)');
const navigationToggle=document.getElementById('nav-toggle');
const accountMenu=document.getElementById('account-menu');
const notificationMenu=document.getElementById('notification-menu');
const notificationToggle=document.getElementById('notification-toggle');
const notificationPanel=document.getElementById('notification-panel');
const notificationList=document.getElementById('notification-list');
const notificationCount=document.getElementById('notification-count');
const notificationBell=document.createElement('span');
notificationBell.className='notification-bell';
notificationBell.append(window.hrIcon('bell'));
notificationToggle.replaceChildren(notificationBell,notificationCount);
function renderNotifications(){
    notificationCount.hidden=unreadNotificationCount===0;
    notificationCount.textContent=unreadNotificationCount>99?'99+':String(unreadNotificationCount);
    notificationToggle.setAttribute('aria-label',unreadNotificationCount?`Notifications, ${unreadNotificationCount} unread`:'Notifications');
    document.getElementById('notification-panel-count').textContent=unreadNotificationCount?`${unreadNotificationCount} new`:'No new notifications';
    notificationList.replaceChildren();
    if(!notificationItems.length){
        const empty=document.createElement('p');empty.className='notification-empty';empty.textContent='You’re all caught up.';notificationList.append(empty);return;
    }
    notificationItems.forEach(item=>{
        const row=document.createElement('article');row.className='notification-item'+(item.unread?' is-unread':'');
        const icon=document.createElement('span');icon.className='notification-item-icon';icon.append(window.hrIcon('wallet'));
        const copy=document.createElement('div');copy.className='notification-item-copy';
        const message=document.createElement('p');message.textContent=item.message;
        const time=document.createElement('time');time.textContent=item.created_at||'Just now';
        copy.append(message,time);row.append(icon,copy);notificationList.append(row);
    });
}
function closeNotifications(){notificationPanel.hidden=true;notificationToggle.setAttribute('aria-expanded','false');}
async function openNotifications(){
    const opening=notificationPanel.hidden;
    if(!opening){closeNotifications();return;}
    accountMenu.open=false;closeNavigation();notificationPanel.hidden=false;notificationToggle.setAttribute('aria-expanded','true');
    if(!unreadNotificationCount)return;
    const ids=notificationItems.filter(item=>item.unread).map(item=>item.id);
    try{
        await request('notifications_read',{data:{ids}});
        notificationItems.forEach(item=>{item.unread=false;});
        unreadNotificationCount=0;renderNotifications();
    }catch(error){notify(error.message,'error');}
}
notificationToggle.onclick=openNotifications;
document.addEventListener('click',event=>{if(!notificationMenu.contains(event.target))closeNotifications();});
function closeNavigation(){document.body.classList.remove('nav-open');navigationToggle.setAttribute('aria-expanded','false');navigationToggle.textContent='Menu';}
navigationToggle.onclick=()=>{const open=!document.body.classList.contains('nav-open');accountMenu.open=false;closeNotifications();document.body.classList.toggle('nav-open',open);navigationToggle.setAttribute('aria-expanded',String(open));navigationToggle.textContent=open?'Close':'Menu';};
document.getElementById('nav-backdrop').onclick=()=>{closeNavigation();navigationToggle.focus();};
document.getElementById('workspace-sidebar').addEventListener('click',event=>{if(mobileNavigation.matches && event.target.closest('button')){closeNavigation();content.focus({preventScroll:true});}});
document.querySelector('.header-actions').addEventListener('click',()=>{accountMenu.open=false;closeNavigation();});
accountMenu.addEventListener('toggle',()=>{if(accountMenu.open)closeNavigation();});
document.addEventListener('click',event=>{if(!accountMenu.contains(event.target))accountMenu.open=false;});
document.addEventListener('keydown',event=>{if(event.key==='Escape'){closeNavigation();accountMenu.open=false;closeNotifications();}});
mobileNavigation.addEventListener('change',closeNavigation);
const escapeHtml=value=>String(value ?? '').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const label=value=>value.replace(/_/g,' ');
async function request(action, options={}) {
    const response=await fetch('api.php?'+new URLSearchParams({action,...options.params}),options.data ? {method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':csrf},body:JSON.stringify(options.data)} : {});
    if(response.status===401){const token=new URLSearchParams(location.search).get('email_token');if(token)sessionStorage.setItem('terpho-email-token',token);location.href='index.html';throw new Error('Please sign in.');}
    const data=await response.json(); if(!response.ok) throw new Error(data.message || 'Request failed.'); return data;
}
function notify(message,type='success'){
    const container=document.getElementById('notification-container');
    const node=document.createElement('div');
    const isError=type==='error';
    node.className='notification-toast'+(isError?' notification-error':' notification-success');
    node.setAttribute('role',type==='error'?'alert':'status');
    node.setAttribute('aria-live',isError?'assertive':'polite');
    const icon=document.createElement('span');
    icon.className='notification-toast-icon';
    icon.append(window.hrIcon(isError?'alert':'check'));
    const copy=document.createElement('div');
    copy.className='notification-toast-copy';
    const title=document.createElement('strong');
    title.className='notification-toast-title';
    title.textContent=isError?'Needs attention':'Done';
    const text=document.createElement('span');
    text.className='notification-message';
    text.textContent=message;
    copy.append(title,text);
    const close=document.createElement('button');
    close.className='notification-close';
    close.type='button';
    close.setAttribute('aria-label','Dismiss notification');
    close.textContent='×';
    const dismiss=()=>{node.classList.add('is-leaving');window.setTimeout(()=>node.remove(),180);};
    close.onclick=dismiss;
    node.append(icon,copy,close);
    container.append(node);
}
function scheduleEmployeeNotificationPoll(delay){
    clearTimeout(notificationPollTimer);
    if(isAdmin||!employeeLinked||document.visibilityState!=='visible')return;
    notificationPollTimer=window.setTimeout(pollEmployeeNotifications,delay);
}
async function pollEmployeeNotifications(){
    if(isAdmin||!employeeLinked||document.visibilityState!=='visible'||notificationPollInFlight)return;
    notificationPollInFlight=true;
    try {
        const data=await request('notifications');
        const previousItems=new Map(notificationItems.map(item=>[Number(item.id),item]));
        notificationItems=data.notifications.map(notification=>{
            const unread=!notification.read_at;
            const previous=previousItems.get(Number(notification.id));
            if(unread&&(!previous||!previous.unread))notify(notification.message);
            return {...notification,unread};
        });
        unreadNotificationCount=notificationItems.filter(item=>item.unread).length;
        renderNotifications();
    }catch(error){console.error('Unable to check payslip notifications:',error);}
    finally{
        notificationPollInFlight=false;
        scheduleEmployeeNotificationPoll(60000+Math.random()*30000);
    }
}
document.addEventListener('visibilitychange',()=>{
    if(document.visibilityState==='visible')scheduleEmployeeNotificationPoll(5000+Math.random()*10000);
    else clearTimeout(notificationPollTimer);
});
renderNotifications();
function renderNav(filter='') {
    const nav=document.getElementById('module-nav');nav.replaceChildren();
    modules.filter(m=>m.name.toLowerCase().includes(filter.toLowerCase())).forEach(m=>{
        const button=document.createElement('button');button.className=current?.table===m.table?'active':'';
        button.append(window.hrIcon(window.hrIconForLabel(m.name)),document.createTextNode(m.name));
        button.addEventListener('click',()=>{current=m;page=1;query='';renderNav(document.getElementById('module-filter').value);loadModule();});nav.append(button);
    });
}
function dashboard(){
    generation++;current=null;renderNav(document.getElementById('module-filter').value);
    if(typeof window.renderStudyDashboard==='function'){window.renderStudyDashboard();return;}
    if(!isAdmin){
        content.innerHTML='<section class="dashboard-intro"><div class="eyebrow">EMPLOYEE PORTAL</div><h1>Welcome, '+escapeHtml(document.getElementById('signed-in').textContent)+'</h1><p>View your profile, attendance, payslips, and leave records using the menu.</p></section><aside class="preview-notice">'+(employeeLinked?'Your portal shows only records linked to your Employee ID. Contact your administrator if a record needs updating.':'Your login is ready. Ask your administrator to link your account to your Employee ID before your records can appear.')+'</aside>';
        return;
    }
    content.innerHTML='<section class="dashboard-intro"><div class="eyebrow">YOUR WORKSPACE AT A GLANCE</div><h1>Welcome to Terpho HRIS</h1><p>Manage your organization using the modules on the left.</p></section><div class="module-grid" id="quick-modules"></div><aside class="preview-notice"><strong>Connected to your local database</strong><br>All '+modules.length+' available modules are connected for record management. Payroll figures and statutory rates must be entered and reviewed; automatic payroll calculation and device integration are not included.</aside>';
    const quick=document.getElementById('quick-modules');
    ['tbl_emp_info','tbl_attendance','tbl_payslip','tbl_department','tbl_account','tbl_leave_request'].forEach(table=>{
        const module=modules.find(m=>m.table===table);if(!module)return;
        const card=document.createElement('article');card.className='module';
        const icon=document.createElement('span');icon.className='module-icon';icon.append(window.hrIcon(window.hrIconForLabel(module.name)));card.append(icon);
        const content=document.createElement('div');card.append(content);
        content.innerHTML='<div class="eyebrow">HR RECORDS</div><h2>'+escapeHtml(module.name)+'</h2><p>View, search, add, and update records.</p><button class="secondary">Open module &rarr;</button>';
        content.querySelector('button').onclick=()=>{current=module;page=1;query='';renderNav();loadModule();};quick.append(card);
    });
}
async function loadModule(){
    const token=++generation;content.innerHTML='<p>Loading records...</p>';
    try {
        const data=await request('records',{params:{table:current.table,page,q:query}});if(token!==generation)return;
        records=data.records;fields=data.fields;primary=isAdmin?data.primary:null;
        const isPayslipModule=current.table==='tbl_payslip';
        const distributedPayslips=new Set(data.distributed_payslips||[]);
        content.innerHTML='<div class="dashboard-intro"><div class="eyebrow">RECORD MANAGEMENT</div><h1>'+escapeHtml(current.name)+'</h1><p>'+data.total+' record(s)</p></div><div class="record-toolbar"><form id="search-form"><input aria-label="Search records" name="q" type="search" placeholder="Search this module" value="'+escapeHtml(query)+'"><button class="secondary">Search</button></form><div class="record-toolbar-actions"><button id="add-record" class="secondary" type="button">+ Add record</button>'+(isAdmin&&isPayslipModule?'<button id="send-all-payslip-notifications" class="open-button" type="button">Send payslips by Gmail to all employees</button><button id="preview-notification" class="secondary" type="button">Preview notification</button>':'')+'</div></div><div class="table-scroll"><table><thead><tr>'+fields.map(f=>'<th>'+escapeHtml(label(f.name))+'</th>').join('')+(primary?'<th>Actions</th>':'')+'</tr></thead><tbody>'+records.map((record,index)=>'<tr>'+fields.map(f=>'<td title="'+escapeHtml(record[f.name])+'">'+escapeHtml(String(record[f.name]??'').slice(0,120))+'</td>').join('')+(primary?'<td class="row-actions"><button class="secondary edit-record" data-index="'+index+'" type="button">Edit</button><button class="secondary delete-record" data-index="'+index+'" type="button">Delete</button>'+(isAdmin&&isPayslipModule?'<button class="secondary notify-payslip" data-index="'+index+'" type="button">'+(distributedPayslips.has(Number(record[primary]))?'Resend notification':'Notify employee')+'</button>':'')+'</td>':'')+'</tr>').join('')+'</tbody></table></div>'+(!records.length?'<div class="empty-state"><h2>No records found</h2><p>Add your first record, or try a different search.</p></div>':'')+'<div class="pagination-controls"><button id="previous-page" class="secondary" type="button" '+(page<=1?'disabled':'')+'>Previous</button><span>Page '+page+' of '+Math.max(1,Math.ceil(data.total/25))+'</span><button id="next-page" class="secondary" type="button" '+(page*25>=data.total?'disabled':'')+'>Next</button></div>';
        document.getElementById('search-form').onsubmit=e=>{e.preventDefault();query=new FormData(e.target).get('q');page=1;loadModule();};
        document.getElementById('add-record').onclick=()=>openRecord(null);
        document.getElementById('add-record').hidden=!isAdmin;
        const previewNotification=document.getElementById('preview-notification');
        if(previewNotification)previewNotification.onclick=()=>notify('Sample: A new payslip is available in My Payslips.');
        const sendAllPayslipNotifications=document.getElementById('send-all-payslip-notifications');
        if(sendAllPayslipNotifications)sendAllPayslipNotifications.onclick=async()=>{
            if(!confirm('Send portal notifications and Gmail payslip emails to every employee who has a linked portal login and valid employee email?'))return;
            sendAllPayslipNotifications.disabled=true;
            try{
                const result=await request('distribute_all_payslips',{data:{}});
                notify(result.message);
                await loadModule();
            }catch(error){notify(error.message,'error');sendAllPayslipNotifications.disabled=false;}
        };
        if(!isAdmin && !records.length) content.querySelector('.empty-state p').textContent='No matching records are linked to your account. Contact your administrator for assistance.';
        document.getElementById('previous-page').onclick=()=>{page--;loadModule();};document.getElementById('next-page').onclick=()=>{page++;loadModule();};
        content.querySelectorAll('.edit-record').forEach(b=>b.onclick=()=>openRecord(records[b.dataset.index]));
        content.querySelectorAll('.notify-payslip').forEach(b=>b.onclick=async()=>{
            const record=records[b.dataset.index];b.disabled=true;
            try{const result=await request('distribute_payslip',{data:{id:record[primary]}});notify(result.message);await loadModule();}
            catch(error){notify(error.message,'error');b.disabled=false;}
        });
        content.querySelectorAll('.delete-record').forEach(b=>b.onclick=async()=>{
            const record=records[b.dataset.index];const warning=current.table==='tbl_emp_info'?' This also deletes this employee\'s linked login and associated payslips; shared payroll periods are kept.':'';
            if(!confirm('Delete record '+record[primary]+' from '+current.name+'?'+warning+' This cannot be undone.'))return;
            b.disabled=true;try{const result=await request('delete',{params:{table:current.table},data:{id:record[primary]}});notify(result.message);await loadModule();}catch(error){notify(error.message,'error');b.disabled=false;}
        });
    }catch(error){if(token===generation){content.replaceChildren();const p=document.createElement('p');p.textContent=error.message;content.append(p);}}
}
async function openRecord(record){
    if(!isAdmin)return;
    const table=current.table,token=generation;
    editing=record;document.getElementById('dialog-title').textContent=(record?'Edit ':'Add ')+current.name;document.getElementById('form-message').textContent='';
    const holder=document.getElementById('record-fields');holder.replaceChildren();
    let employees=null;
    if(table==='tbl_payslip'){
        try{employees=(await request('users')).employees;}
        catch(error){notify('Unable to load employees for the payslip: '+error.message,'error');return;}
        if(token!==generation||current?.table!==table)return;
    }
    fields.filter(f=>!f.auto).forEach((field,index)=>{
        const wrapper=document.createElement('div'),title=document.createElement('label');title.htmlFor='field-'+index;title.textContent=label(field.name)+(field.required?' *':'');
        if(field.name==='Employee_ID'&&employees){
            const select=document.createElement('select');select.id=title.htmlFor;select.name=field.name;select.required=true;
            const placeholder=document.createElement('option');placeholder.value='';placeholder.textContent=employees.length?'Select employee':'No employees available';select.append(placeholder);
            employees.forEach(employee=>{
                const option=document.createElement('option');option.value=employee.Employee_ID;
                option.textContent=[employee.Last_Name,employee.First_Name].filter(Boolean).join(', ')+' ('+employee.Employee_ID+')';
                select.append(option);
            });
            const existingId=String(record?.Employee_ID??'');
            if(existingId&&!employees.some(employee=>employee.Employee_ID===existingId)){
                const option=document.createElement('option');option.value=existingId;option.textContent=existingId+' (profile missing or duplicated)';select.append(option);
            }
            select.value=existingId;wrapper.append(title,select);holder.append(wrapper);return;
        }
        const input=document.createElement(/text/i.test(field.type)?'textarea':'input');input.id=title.htmlFor;input.name=field.name;input.required=field.required;
        if(input.tagName==='INPUT'){
            input.type=/^date$/.test(field.type)?'date':/^datetime|timestamp/.test(field.type)?'datetime-local':/^time\b/.test(field.type)?'time':/int|decimal|float|double/.test(field.type)?'number':'text';
            if(input.type==='number')input.step='any';
            const max=field.type.match(/varchar\((\d+)\)/);if(max)input.maxLength=Number(max[1]);
        }
        input.value=record?.[field.name]??'';wrapper.append(title,input);holder.append(wrapper);
    });document.getElementById('record-dialog').showModal();
}
document.getElementById('record-form').onsubmit=async e=>{
    e.preventDefault();const button=e.target.querySelector('[type="submit"]');button.disabled=true;
    try{const data={values:Object.fromEntries(new FormData(e.target))};if(editing)data.id=editing[primary];await request('save',{params:{table:current.table},data});document.getElementById('record-dialog').close();notify('Record saved.');await loadModule();}catch(error){document.getElementById('form-message').textContent=error.message;}finally{button.disabled=false;}
};
document.getElementById('close-dialog').onclick=()=>document.getElementById('record-dialog').close();
document.getElementById('module-filter').oninput=e=>renderNav(e.target.value);
document.getElementById('dashboard-button').onclick=dashboard;
document.getElementById('logout-button').onclick=async()=>{try{await request('logout',{data:{}});location.href='index.html';}catch(error){notify(error.message,'error');}};
document.getElementById('password-button').onclick=()=>{document.getElementById('password-form').reset();document.getElementById('password-message').textContent='';document.getElementById('password-dialog').showModal();};
document.getElementById('close-password').onclick=()=>document.getElementById('password-dialog').close();
document.getElementById('password-form').onsubmit=async e=>{e.preventDefault();try{await request('password',{data:Object.fromEntries(new FormData(e.target))});document.getElementById('password-dialog').close();notify('Password updated.');}catch(error){document.getElementById('password-message').textContent=error.message;}};
async function manageUsers(){
    if(!isAdmin)return;
    const token=++generation;current=null;renderNav();content.textContent='Loading user logins...';
    try{
        const data=await request('users');if(token!==generation)return;
        content.innerHTML='<section class="dashboard-intro"><div class="eyebrow">ADMINISTRATION</div><h1>User logins</h1><p>Create employee logins and link them to an existing Employee ID. Unlinked users can sign in but cannot see employee records.</p></section><section class="module"><h2 id="user-form-title">Create user login</h2><form id="user-login-form"><input type="hidden" name="id"><div class="record-fields"><div><label for="login-username">Username</label><input id="login-username" name="username" pattern="[a-zA-Z0-9_.-]{3,50}" autocomplete="off" required></div><div><label for="login-employee">Employee (optional)</label><select id="login-employee" name="employee_id"><option value="">No employee linked</option>'+data.employees.map(employee=>'<option value="'+escapeHtml(employee.Employee_ID)+'">'+escapeHtml(employee.Employee_ID+' ? '+employee.Last_Name+', '+employee.First_Name)+'</option>').join('')+'</select><small>Select an existing employee. If missing, add their profile under Employee records first. An unlinked login can sign in but cannot access employee records.</small></div><div><label for="login-password">Password (at least 10 characters)</label><input id="login-password" name="password" type="password" minlength="10" autocomplete="new-password" required><button class="secondary" type="button" id="toggle-login-password" aria-controls="login-password" aria-pressed="false">Show password</button><small>Leave blank when editing to keep the current password.</small></div></div><p id="user-login-message" role="alert"></p><button class="open-button" type="submit">Save user login</button><button class="secondary" type="button" id="reset-user-form">New user</button></form></section><h2>Existing user logins</h2><div class="table-scroll"><table><thead><tr><th>Username</th><th>Employee ID</th><th>Action</th></tr></thead><tbody>'+data.users.map((user,index)=>'<tr><td>'+escapeHtml(user.username)+'</td><td>'+escapeHtml(user.employee_id || 'Not linked')+'</td><td><button class="secondary edit-login" data-index="'+index+'">Edit login</button></td></tr>').join('')+'</tbody></table></div>';
        const form=document.getElementById('user-login-form');
        const passwordToggle=document.getElementById('toggle-login-password');
        const hidePassword=()=>{form.elements.password.type='password';passwordToggle.textContent='Show password';passwordToggle.setAttribute('aria-pressed','false');};
        passwordToggle.onclick=()=>{const show=form.elements.password.type==='password';form.elements.password.type=show?'text':'password';passwordToggle.textContent=show?'Hide password':'Show password';passwordToggle.setAttribute('aria-pressed',String(show));};
        document.getElementById('reset-user-form').onclick=()=>{hidePassword();form.reset();form.elements.id.value='';form.elements.password.required=true;document.getElementById('user-form-title').textContent='Create user login';};
        content.querySelectorAll('.edit-login').forEach(button=>button.onclick=()=>{hidePassword();const user=data.users[button.dataset.index];form.elements.id.value=user.id;form.elements.username.value=user.username;if(user.employee_id && ![...form.elements.employee_id.options].some(option=>option.value===user.employee_id)){const option=new Option(user.employee_id+' (profile missing or duplicated)',user.employee_id);form.elements.employee_id.add(option);}form.elements.employee_id.value=user.employee_id||'';form.elements.password.value='';form.elements.password.required=false;document.getElementById('user-form-title').textContent='Edit user login';form.elements.username.focus();});
        form.onsubmit=async event=>{event.preventDefault();const button=form.querySelector('[type="submit"]');button.disabled=true;try{const values=Object.fromEntries(new FormData(form));if(!values.id)delete values.id;await request('users',{data:values});notify('User login saved.');await manageUsers();}catch(error){document.getElementById('user-login-message').textContent=error.message;button.disabled=false;}};
    }catch(error){if(token===generation)content.textContent=error.message;}
}
request('modules').then(data=>{
    modules=data.modules;csrf=data.csrf;isAdmin=data.role==='admin';employeeLinked=data.linked;
    if(!isAdmin&&employeeLinked)scheduleEmployeeNotificationPoll(0);
    document.getElementById('signed-in').textContent=data.username;
    if(isAdmin){const button=document.createElement('button');button.className='secondary';button.textContent='User logins';button.onclick=manageUsers;document.querySelector('.header-actions').prepend(button);
        const guide=document.createElement('a');guide.className='secondary';guide.href='guide.html';guide.target='_blank';guide.rel='noopener';guide.textContent='User guide';document.getElementById('logout-button').before(guide);
    }
    dashboard();
}).catch(error=>{content.textContent=error.message;});
