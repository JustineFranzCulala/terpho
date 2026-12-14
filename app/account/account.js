// account list html
function readaccountTemplate(data, keywords){
 
    var read_account_html=`
        <!-- search accounts form -->
        <form id='search-account-form' action='#' method='post'>
        <div class='input-group pull-left w-30-pct'>
 
            <input type='text' style='width: 721px;' value='` + keywords + `' name='keywords' class='form-control account-search-keywords' placeholder='Search account by IDs or names...' />
 
            <span class='input-group-btn'>
                <button type='submit' class='btn btn-default' type='button'>
                    <span class='glyphicon glyphicon-search'></span>
                </button>
            </span>
 
        </div>
        </form>
 
        <!-- when clicked, it will load the create account form -->
        <div id='create-account' class='btn btn-primary pull-right m-b-15px create-account-button'>
            <span class='glyphicon glyphicon-plus'></span> <b>Create Account</b>
        </div>
 
        <!-- start table -->
        <table class='table table-bordered table-hover'>
 
            <!-- creating our table heading -->
            <tr>
                <th style="background-color: #337ab7; color: white;" class='w-10-pct'>ID</th>
                <th style="background-color: #337ab7; color: white;" class='w-10-pct'>Account_ID</th>
                <th style="background-color: #337ab7; color: white;" class='w-10-pct'>Department_ID</th>
                <th style="background-color: #337ab7; color: white;" class='w-20-pct text-align-center'>Actions</th>
            </tr>`;
 
     // loop through returned list of data
    $.each(data.records, function(key, val) {
 
        // creating new table row per record
        read_account_html+=`<tr>
 
            <td>` + val.id + `</td>
            <td>` + val.Account_ID + `</td>
            <td>` + val.Department_ID + `</td>

            <!-- 'action' buttons -->
        <td style='text-align:center'>
            <!-- read account button -->
            <button class='btn btn-primary m-r-10px read-one-account-button' data-id='` + val.id + `'>
                <span class='glyphicon glyphicon-eye-open'></span> <b>Read</b>
            </button>

            <!-- edit button -->
            <button class='btn btn-info m-r-10px update-account-button' data-id='` + val.id + `'>
                <span class='glyphicon glyphicon-edit'></span> <b>Edit</b>
            </button>

            <!-- delete button -->
            <button class='btn btn-danger delete-account-button' data-id='` + val.id + `'>
                <span class='glyphicon glyphicon-trash'></span> <b>Delete</b>
            </button>
        </td>

    </tr>`;
    });
 
    // end table
    read_account_html+=`</table>`
    // pagination
     if(data.paging){
        read_account_html+="<ul class='pagination pull-left margin-zero padding-bottom-2em'>";
     
            // first page
            if(data.paging.first!=""){
                read_account_html+="<li><a data-page-account='" + data.paging.first + "'>First Page</a></li>";
            }
     
            // loop through pages
            $.each(data.paging.pages, function(key, val){
                var active_page=val.current_page=="yes" ? "class='active'" : "";
                read_account_html+="<li " + active_page + "><a data-page-account='" + val.url + "'>" + val.page + "</a></li>";
            });
     
            // last page
            if(data.paging.last!=""){
                read_account_html+="<li><a data-page-account='" + data.paging.last + "'>Last Page</a></li>";
            }
         read_account_html+="</ul>";
        }
;
 
    // inject to 'page-content' of our app
    $("#page-content").html(read_account_html);
}
