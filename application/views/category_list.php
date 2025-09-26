<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Movie Categories</h3>
        <button class="btn btn-primary open-add" data-bs-toggle="modal" data-bs-target="#categoryModal">
            Add Category
        </button>
    </div>

    <table id="categoryTable" class="table table-bordered display">
        <thead>
            <tr>
                <th>ID</th>
                <th>Movie Category</th>
                <th>Movie Name</th>
                <th>Language</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>


<div class="modal fade" id="categoryModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="categoryForm" method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Add Category</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <label>Movie Category</label>
          <input type="text" name="movie_category" id="movieCategory" class="form-control" required><br>
          <label>Movie Name</label>
          <input type="text" name="movie_name" id="movieName" class="form-control" required><br>
          <label>Language</label>
          <input type="text" name="language" id="language" class="form-control" required><br>
          <div id="statusDiv" style="display:none;">
            <label>Status</label>
            <select name="status" id="status" class="form-control">
              <option value="1">Active</option>
              <option value="0">Inactive</option>
              <option value="2">Deleted</option>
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


<script>
$(document).ready(function(){
    var table = $('#categoryTable').DataTable({
        "processing": true,
        "serverSide": false, // set true if you want CI pagination
        "ajax": {
            "url": "<?= base_url('category/get_all') ?>",
            "type": "GET",
            "dataSrc": ""
        },
        "columns": [
            { "data": "id" },
            { "data": "movie_category" },
            { "data": "movie_name" },
            { "data": "language" },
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
                            data-category="${row.movie_category}"
                            data-name="${row.movie_name}"
                            data-language="${row.language}"
                            data-status="${row.status}"
                            data-bs-toggle="modal" 
                            data-bs-target="#categoryModal">Edit</button>

                        <button class="btn btn-sm btn-danger delete-btn" data-id="${row.id}">Delete</button>
                    `;
                }
            }
        ],
        "columnDefs":[{ "className": "dt-center", "targets": "_all" }]
    });

    // --- Add ---
    $(document).on("click",".open-add",function(){
        $("#modalTitle").text("Add Category");
        $("#categoryForm").attr("action","<?= base_url('category/add') ?>");
        $("#movieCategory").val("");
        $("#movieName").val("");
        $("#language").val("");
        $("#statusDiv").hide();
    });

    // --- Edit ---
    $(document).on("click",".open-edit",function(){
        var id = $(this).data("id");
        var category = $(this).data("category");
        var name = $(this).data("name");
        var lang = $(this).data("language");
        var status = $(this).data("status");

        $("#modalTitle").text("Edit Category");
        $("#categoryForm").attr("action","<?= base_url('category/edit/') ?>"+id);
        $("#movieCategory").val(category);
        $("#movieName").val(name);
        $("#language").val(lang);
        $("#status").val(status);
        $("#statusDiv").show();
    });

    // --- Delete ---
    $(document).on("click",".delete-btn",function(){
        var id = $(this).data("id");
        Swal.fire({
            title: 'Are you sure?',
            text: "This category will be soft deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if(result.isConfirmed){
                $.ajax({
                    url: "<?= base_url('category/delete/') ?>"+id,
                    type: "POST",
                    success: function(){
                        table.ajax.reload(null, false); // reload table
                        Swal.fire('Deleted!','Category has been deleted.','success');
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
