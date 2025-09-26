<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>User List</h3>
        <div class="d-flex justify-content-end mb-3">
            <button class="btn btn-primary open-add" data-bs-toggle="modal" data-bs-target="#userModal">Add User</button>
        </div>
    </div>

    <table id="userTable" class="display table table-bordered">
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Email</th><th>Admin</th><th>Status</th><th>Action</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <div class="modal fade" id="userModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <form method="post" id="userForm">
            <div class="modal-header">
              <h5 class="modal-title" id="modalTitle">Add New User</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
              <label>Name:</label>
              <input type="text" name="name" id="userName" class="form-control"><br>

              <label>Email:</label>
              <input type="email" name="email" id="userEmail" class="form-control"><br>

              <label>Password:</label>
              <input type="password" name="password" id="userPassword" class="form-control"><br>

              <div id="statusDiv" style="display:none;">
                <label>Status:</label>
                <select name="status" id="status" class="form-control">
                  <option value="1">Active</option>
                  <option value="0">Inactive</option>
                  <option value="2">Deleted</option>
                </select><br>

                <label>Role:</label>
                <select name="is_admin" id="isAdmin" class="form-control">
                  <option value="1">Admin</option>
                  <option value="0">User</option>
                </select>
              </div>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-success">Save</button>
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </form>
        </div>
      </div>
    </div>

</div>


<script>
$(document).ready(function(){
    var table = $('#userTable').DataTable({
        "processing": true,
        "serverSide": false,
        "ajax": {
            "url": "<?= base_url('auth/fetch_users') ?>",
            "type": "GET",
            "dataSrc": ""
        },
        "columns": [
            { "data": "id" },
            { "data": "name" },
            { "data": "Email" },
            { 
                "data": "is_admin",
                "render": function(data){
                    return data == 1 ? "Admin" : "User";
                }
            },
            { 
                "data": "status",
                "render": function(data){
                    if(data == 1) return "Active";
                    else if(data == 0) return "Inactive";
                    else return "Deleted";
                }
            },
            { 
                "data": null,
                "render": function(data,type,row){
                    return `
                        <button class="btn btn-sm btn-primary open-edit" 
                            data-id="${row.id}"
                            data-name="${row.name}"
                            data-email="${row.Email}"
                            data-status="${row.status}"
                            data-admin="${row.is_admin}"
                            data-bs-toggle="modal" 
                            data-bs-target="#userModal">Edit</button>

                        <button class="btn btn-sm btn-danger delete-btn" data-id="${row.id}">Delete</button>
                    `;
                }
            }
        ],
        "columnDefs":[{ "className": "dt-center", "targets": "_all" }]
    });
    

    
    $(document).on("click",".open-add",function(){
        $("#modalTitle").text("Add New User");
        $("#userForm").attr("action","<?= base_url('auth/add_user') ?>");
        $("#userName").val("");
        $("#userEmail").val("");
        $("#userPassword").val("");
        $("#statusDiv").hide();
    });


    $(document).on("click",".open-edit",function(){
        var id = $(this).data("id");
        var name = $(this).data("name");
        var email = $(this).data("email");
        var status = $(this).data("status");
        var admin = $(this).data("admin");

        $("#modalTitle").text("Edit User");
        $("#userForm").attr("action","<?= base_url('auth/edit_user/') ?>"+id);
        $("#userName").val(name);
        $("#userEmail").val(email);
        $("#userPassword").val(""); 
        $("#status").val(status);
        $("#isAdmin").val(admin);
        $("#statusDiv").show();
    });
    $(document).on("click",".delete-btn",function(){
        var id = $(this).data("id");
        Swal.fire({
            title: 'Are you sure?',
            text: "This user will be soft deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if(result.isConfirmed){
                $.ajax({
                    url: "<?= base_url('auth/delete_user/') ?>"+id,
                    type: "POST",
                    success: function(){
                        table.ajax.reload(null, false);
                        Swal.fire('Deleted!','User has been deleted.','success');
                    },
                    error: function(){
                        Swal.fire('Error!','Something went wrong.','error');
                    }
                });
            }
        });
    });
    
       
    
});
</script>
