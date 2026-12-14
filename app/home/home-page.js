$(document).ready(function () { showHomePage(); });
function showHomePage() {
    $('#page-content').html(`
        <main>
            <section class="dashboard-intro"><div class="eyebrow">YOUR WORKSPACE AT A GLANCE</div><h2>Welcome to Terpho HRIS</h2><p>A central space for your people and everyday HR tasks.</p><a href="index.html">Back to welcome &rarr;</a></section>
            <section class="module-grid" aria-label="HR modules">
                <article class="module"><div class="eyebrow">01 / ADMINISTRATION</div><h3>Account management</h3><p>View and maintain the accounts used by your organization.</p><a href="#" class="read-account-button">View account list &rarr;</a><small>Requires database connection</small></article>
                <article class="module"><div class="eyebrow">02 / PEOPLE</div><h3>Employee information</h3><p>Keep employee profiles and organizational information together.</p><small>Interface not connected yet</small></article>
                <article class="module"><div class="eyebrow">03 / OPERATIONS</div><h3>Attendance &amp; payroll</h3><p>A workspace for attendance records, payroll periods, and payslips.</p><small>Interface not connected yet</small></article>
            </section>
            <aside class="preview-notice"><strong>You are viewing the interface preview.</strong><br>This page does not display live employee data. Import the project database and configure the connection to use account management. Authentication is not configured in this copy.</aside>
        </main><footer class="dashboard-footer">Terpho HRIS &middot; Human Resource Information System</footer>`);
    changePageTitle('Dashboard');
}
