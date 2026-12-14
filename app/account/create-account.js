$(document).ready(function(){
 
    // show html form when 'create account' button was clicked
    $(document).on('click', '.create-account-button', function(){
            var create_account_html=`
            
            <!-- 'read account' button to show list of account -->
            <div id='read-account' class='btn btn-primary pull-right m-b-15px read-account-button'>
                <span class='glyphicon glyphicon-list'></span> <b>Read Accounts</b>
            </div>
            <!-- 'create account' html form -->
            <form id='create-account-form' action='#' method='post' border='0'>

                <table class='table table-responsive table-bordered'>
                <tr>
                <th style="background-color: #337ab7; color: white;">
                <center>
                <font style="font-size: 24px;">
                Enter Account Information
                </font>
                </center>
                </th>
                </tr>
                </table>
                <table class='table table-hover table-responsive table-bordered'>
              

                    <tr>
                        <td  class='w-25-pct'><b>Account ID</b></td>
                        <td  class='w-75-pct'><input type='text' name='Account_ID' class='form-control' required /></td>
                    </tr>

                    <tr>
                        <td  class='w-25-pct'><b>Department ID</b></td>
                        <td  class='w-75-pct'><input type='text' name='Department_ID' class='form-control' required /></td>
                    </tr>

                    
                    </table>
                    <table class='table table-hover table-responsive table-bordered'>
                    <center>
                    <tr>
                        <td>
                            <center>
                            <button class='btn btn-danger read-account-button'>
                            <span class='glyphicon glyphicon-chevron-left'></span> <b>Cancel</b>
                            </button>

                            <button type='submit' class='btn btn-primary'>
                            <span class='glyphicon glyphicon-plus'></span> <b>Create Account</b>
                            </button>
                            </center>
                        </td>
                    </tr>
                </table>
            </form>`;
            // inject html to 'page-content' of our app
            $("#page-content").html(create_account_html);
            
            // chage page title
            changePageTitle("Create Account");
        });
    });
 
    // will run if create account form was submitted
    $(document).on('submit', '#create-account-form', function(){
        // get form data
        var form_data=JSON.stringify($(this).serializeObject());
        // submit form data to api
        $.ajax({
            url: getUrl() + "account/create-account.php",
            type : "POST",
            contentType : 'application/json',
            data : form_data,
            success : function(result) {
                // account was created, go back to account list
                showaccountFirstPage();
            },
            error: function(xhr, resp, text) {
                // show error to console
                console.log(xhr, resp, text);
            }
        });
        
        return false;
    });

