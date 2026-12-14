$(document).ready(function(){
 
    // handle 'read one' button click
    $(document).on('click', '.read-one-account-button', function(){
         // account ID will be here
        // get account id
        var id = $(this).attr('data-id');
        // read account record based on given ID
        $.getJSON(getUrl() + "account/read-one-account.php?id=" + id, function(data){
             // start html
        var read_one_account_html=`
        
        <!-- when clicked, it will show the account's list -->
        <div id='read-account' class='btn btn-primary pull-right m-b-15px read-account-button'>
            <span class='glyphicon glyphicon-list'></span> <b>Read Accounts</b>
        </div>
        <!-- account data will be shown in this table -->
        <table class='table table-bordered table-hover'>
        <tr>
                <th style="background-color: #337ab7; color: white;">
                <center>
                <font style="font-size: 24px;">
                Account's Information
                </font>
                </center>
                </th>
                </tr>
                </table>
                <table class='table table-hover table-responsive table-bordered'>
            <tr>
                <td class='w-25-pct'><b>ID</b></td>
                <td class='w-75-pct'>` + data.id + `</td>
            </tr>
        
            <tr>
                <td class='w-25-pct'><b>Account ID</b></td>
                <td class='w-75-pct'>` + data.Account_ID + `</td>
            </tr>
        
            <tr>
                <td class='w-25-pct'><b>Department ID</b></td>
                <td class='w-75-pct'>` + data.Department_ID + `</td>
            </tr>

            </table>
            
            <table class='table table-bordered table-hover'>
            <tr>
            <td>
            <center>
            
            <button class='btn btn-primary m-r-10px read-account-button'>
            <span class='glyphicon glyphicon-chevron-left'></span> <b>Back to List</b>
            </button>   

            <button class='btn btn-info m-r-10px update-account-button' data-id='` + data.id + `'>
            <span class='glyphicon glyphicon-edit'></span> <b>Edit</b>
            </button>

            <button class='btn btn-danger m-r-10px delete-account-button' data-id='` + data.id + `'>
            <span class='glyphicon glyphicon-trash'></span> <b>Delete</b>
            </button>
            
            </center>
            </td>
            </tr>
            </table>`;
        // inject html to 'page-content' of our app
        $("#page-content").html(read_one_account_html);
        
        // chage page title
        changePageTitle("Read One Account");
        });       
    }); 
});
