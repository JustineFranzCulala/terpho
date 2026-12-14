$(document).ready(function(){
 
    // when a 'search account' button was clicked
    $(document).on('submit', '#search-account-form', function(){
 
        // get search keywords
        var keywords = $(this).find(":input[name='keywords']").val();
 
        // get data from the api based on search keywords
        $.getJSON(getUrl() + "account/search-account.php?s=" + keywords, function(data){
 
            // template in account.js
            readaccountTemplate(data, keywords);
 
            // chage page title
            changePageTitle("Search account: " + keywords);
 
        });
 
        // prevent whole page reload
        return false;
    }); 
});
