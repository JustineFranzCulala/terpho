$(document).ready(function(){    
 
    // when a 'read account' button was clicked
    $(document).on('click', '.read-account-button', function(){
        showaccountFirstPage();
    });
 
    // when a 'page' button was clicked
    $(document).on('click', '.pagination li', function(){
        // get json url
        var json_url=$(this).find('a').attr('data-page-account');
 
        // show list of accounts
        showaccount(json_url);
    }); 
});

function showaccountFirstPage(){
    var json_url= getUrl() + "account/read-paging-account.php";
    showaccount(json_url);
}
 
// function to show list of accounts
function showaccount(json_url){ 
    // get list of accounts from the API
    $.getJSON(json_url, function(data){
 
        // html for listing accounts
        readaccountTemplate(data, "");
 
        // chage page title
        changePageTitle("Read Accounts"); 
    });
}
