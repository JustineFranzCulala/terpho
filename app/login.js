// Clear form values when returning to the sign-in page, including browser history.
window.addEventListener('pageshow',()=>document.getElementById('login-form').reset());
document.getElementById('login-form').addEventListener('submit', async function(event) {
    event.preventDefault();
    const button=this.querySelector('button'), message=document.getElementById('login-message');
    button.disabled=true; message.textContent='Signing in...';
    try {
        const response=await fetch('login.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(Object.fromEntries(new FormData(this)))});
        const text=await response.text();
        let data;
        try { data=text ? JSON.parse(text) : {}; }
        catch(error) { throw new Error('Server returned no valid JSON. HTTP '+response.status+'. Open login.php and check the PHP error log.'); }
        if(!response.ok) throw new Error(data.message || 'Login request failed.');
        location.href='home.html';
    } catch(error) { message.textContent=error.message || 'Unable to connect. Check that Apache and MySQL are running.'; }
    finally { button.disabled=false; }
});
