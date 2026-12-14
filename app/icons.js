'use strict';

const hrIconPaths={
    home:'M3 10.8 12 3l9 7.8M5.5 9.5V21h13V9.5M9 21v-7h6v7',
    users:'M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM20 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75',
    clock:'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20ZM12 6v6l4 2',
    face:'M12 3H5a2 2 0 0 0-2 2v7M12 3h7a2 2 0 0 1 2 2v7M3 15v4a2 2 0 0 0 2 2h4M21 15v4a2 2 0 0 1-2 2h-4M8 10v1M16 10v1M9 16c1.7 1.3 4.3 1.3 6 0',
    calendar:'M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14H3V6a2 2 0 0 1 2-2ZM8 14h2M14 14h2M8 18h2',
    chart:'M4 19V5M4 19h17M8 15l4-4 3 2 5-6',
    wallet:'M4 6.5h15a2 2 0 0 1 2 2V20H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h13M2 8h19M16 14h5',
    mail:'M3 5h18v14H3zM3 6l9 7 9-7',
    bell:'M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4',
    check:'m5 12 4 4L19 6',
    alert:'M12 9v4M12 17h.01M10.3 3.8 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3l-8.5-14.2a2 2 0 0 0-3.4 0Z',
    grid:'M4 4h6v6H4zM14 4h6v6h-6zM4 14h6v6H4zM14 14h6v6h-6z',
    arrow:'M5 12h14M13 6l6 6-6 6',
    settings:'M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8ZM19.4 15a1.7 1.7 0 0 0 .34 1.88l.06.06-1.6 2.77-.09-.02a1.7 1.7 0 0 0-1.74.5l-.06.07h-3.2l-.04-.09a1.7 1.7 0 0 0-1.55-1.06 1.7 1.7 0 0 0-1.55 1.06l-.04.09h-3.2l-.06-.07a1.7 1.7 0 0 0-1.74-.5l-.09.02-1.6-2.77.06-.06A1.7 1.7 0 0 0 3.6 15l-.09-.04v-3.2l.09-.04a1.7 1.7 0 0 0 .5-1.74l-.02-.09 2.77-1.6.06.06a1.7 1.7 0 0 0 1.88.34l.04-.09h3.2l.04.09a1.7 1.7 0 0 0 1.88.34l.06-.06 2.77 1.6-.02.09a1.7 1.7 0 0 0 .5 1.74l.09.04v3.2l-.09.04Z',
    globe:'M12 22a10 10 0 1 0 0-20 10 10 0 0 0 0 20ZM2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20',
    trash:'M3 6h18M8 6V4h8v2M19 6l-1 15H6L5 6M10 11v6M14 11v6',
    moon:'M20.5 15.5A8.5 8.5 0 0 1 8.5 3.5a8.6 8.6 0 1 0 12 12Z',
    sun:'M12 3v2M12 19v2M3 12h2M19 12h2M5.64 5.64l1.42 1.42M16.94 16.94l1.42 1.42M18.36 5.64l-1.42 1.42M7.06 16.94l-1.42 1.42M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z'
};

const hrIconLabels={
    'Overview':'home',
    'Attendance monitoring':'chart',
    'Employee face enrollment':'face',
    'Payroll distribution':'wallet',
    'Open':'arrow',
    'Employee records':'users',
    'Attendance summary':'chart',
    'My attendance summary':'chart',
    'Time in / time out':'clock',
    'Face attendance':'face',
    'Face enrollment':'face',
    'Face management':'face',
    'Leave review':'calendar',
    'Leave notice':'calendar',
    'Holiday calendar':'calendar',
    'Work schedule':'clock',
    'Payslip distribution':'wallet',
    'My payslips':'wallet',
    'Email delivery':'mail',
    'Email delivery status':'mail',
    'Account Settings':'settings',
    'Save profile':'arrow',
    'Upload An Image':'users',
    'Queue verification email':'mail',
    'Send next queued email':'mail',
    'Open payslip records':'wallet',
    'Retry email':'mail',
    'Open camera and enroll':'face',
    'Start face enrollment':'face',
    'Remove face enrollment':'face',
    'Remove date':'calendar',
    'Time in':'clock',
    'Time out':'clock',
    'View totals':'chart',
    'Other HR records':'grid',
    'My records':'users'
};

window.hrIcon=function(name){
    const svg=document.createElementNS('http://www.w3.org/2000/svg','svg');
    const path=document.createElementNS('http://www.w3.org/2000/svg','path');
    svg.setAttribute('viewBox','0 0 24 24');
    svg.setAttribute('aria-hidden','true');
    svg.setAttribute('focusable','false');
    svg.classList.add('hr-icon');
    path.setAttribute('d',hrIconPaths[name]||hrIconPaths.grid);
    svg.append(path);
    return svg;
};

window.hrIconForLabel=function(label){
    if(label.startsWith('Retry email'))return 'mail';
    return hrIconLabels[label]||'grid';
};
