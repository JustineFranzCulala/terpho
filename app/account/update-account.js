$(document).ready(function(){
 
    // show html form when 'update account' button was clicked
    $(document).on('click', '.update-account-button', function(){
       
        // get account id
        var id = $(this).attr('data-id');
        // read one record based on given account id
        $.getJSON(getUrl() + "account/read-one-account.php?id=" + id, function(data){
        
            // values will be used to fill out our form
            var id = data.id;
            var Account_ID = data.Account_ID;
            var Department_ID = data.Department_ID;

            
           
                
                // store 'update account' html to this variable
                var update_account_html=`
                <div id='read-account' class='btn btn-primary pull-right m-b-15px read-account-button'>
                    <span class='glyphicon glyphicon-list'></span> <b>Read Accounts</b>
                </div>

                <!-- build 'update account' html form -->
                <!-- we used the 'required' html5 property to prevent empty fields -->
                <form id='update-account-form' action='#' method='post' border='0'>
                <table class='table table-responsive table-bordered'>
                <tr>
                <th style="background-color: #337ab7; color: white;">
                <center>
                <font style="font-size: 24px;">
                Update Information
                </font>
                </center>
                </th>
                </tr>
                </table>
                    <table class='table table-hover table-responsive table-bordered'>

                        

                        <tr>
                            <td class='w-25-pct'><b>Account ID</b></td>
                            <td class='w-75-pct'><input value=\"` + Account_ID + `\" type='text' name='Account_ID' class='form-control' required /></td>
                        </tr>


                        <tr>
                            <td class='w-25-pct'><b>Department ID</b></td>
                            <td class='w-75-pct'><input value=\"` + Department_ID + `\" type='text' name='Department_ID' class='form-control' required /></td>
                        </tr>

                
                        <tr>
                      
                            <input value=\"` + id + `\" type='hidden' name='id' class='form-control' />
                     
                        </tr>
                        </table>
                        <table class='table table-hover table-responsive table-bordered'>
                        <tr>
                            <!-- button to submit form -->
                            <td><center>

                            <button class='btn btn-primary read-account-button'>
                            <span class='glyphicon glyphicon-chevron-left'></span><b>Back to List</b>
                            </button>

                            <button type='submit' class='btn btn-info' >
                            <span class='glyphicon glyphicon-edit'></span> <b>Update Account</b>
                            </button>

                            </center>
                            </td>
                
                        </tr>
                
                    </table>
                </form>`;
                // inject to 'page-content' of our app
                $("#page-content").html(update_account_html);
                
                // chage page title
                changePageTitle("Update Account");
                
            });
        });
    });
     
    // will run if 'create account' form was submitted
    $(document).on('submit', '#update-account-form', function(){
        
        // get form data
        var form_data=JSON.stringify($(this).serializeObject());

        // submit form data to api
        $.ajax({
            url: getUrl() + "account/update-account.php",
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

