<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Movie Details</h3>
        <button class="btn btn-primary open-add" data-bs-toggle="modal" data-bs-target="#movieModal">Add Movie</button>
    </div>

    <table id="movieTable" class="table table-bordered display">
        <thead>
            <tr>
                <th>ID</th>
                <th>Movie Name</th>
                <th>Category</th>
                <th>Language</th>
                <th>Actor Name</th>
                <th>Director Name</th>
                <th>Description</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>

<!-- Movie Modal -->
<div class="modal fade" id="movieModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="movieForm" method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Add Movie</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">

          <label>Movie Name</label>
          <select id="movieName" name="movie_name" class="form-control" required>
              <option value="">Select Movie</option>
              <?php foreach($categories as $cat): ?>
                <option value="<?= $cat->movie_name ?>" 
                        data-category="<?= $cat->movie_category ?>" 
                        data-language="<?= $cat->language ?>" 
                        data-category_id="<?= $cat->id ?>">
                        <?= $cat->movie_name ?>
                </option>
              <?php endforeach; ?>
          </select><br>

          <input type="hidden" name="category_id" id="categoryId">

          <label>Category</label>
          <input type="text" id="category" class="form-control" readonly><br>

          <label>Language</label>
          <input type="text" id="language" class="form-control" readonly><br>

          <label>Actor Name</label>
          <input type="text" name="actor_name" id="actorName" class="form-control" required><br>

          <label>Director Name</label>
          <input type="text" name="director_name" id="directorName" class="form-control"><br>

          <label>Description</label>
          <textarea name="description" id="description" class="form-control"></textarea><br>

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
    var table = $('#movieTable').DataTable({
        "processing": true,
        "serverSide": false,
        "ajax": {
            "url": "<?= base_url('movie/get_all') ?>",
            "type": "GET",
            "dataSrc": ""
        },
        "columns": [
            { "data": "id" },
            { "data": "movie_name" },
            { "data": "movie_category" },
            { "data": "language" },
            { "data": "actor_name" },
            { "data": "director_name" },
            { "data": "description" },

            { 
                "data": "status",
                "render": function(data){
                    return data==1?"Active":data==0?"Inactive":"Deleted";
                }
            },
            { 
                "data": null,
                "render": function(data,type,row){
                    return `
                        <button class="btn btn-sm btn-primary open-edit" 
                            data-id="${row.id}"
                            data-category_id="${row.category_id}"
                            data-movie_name="${row.movie_name}"
                            data-actor="${row.actor_name}"
                            data-director="${row.director_name}"
                            data-description="${row.description}"
                            data-category="${row.movie_category}"
                            data-language="${row.language}"
                            data-status="${row.status}"
                            data-bs-toggle="modal" 
                            data-bs-target="#movieModal">Edit</button>
                        <button class="btn btn-sm btn-danger delete-btn" data-id="${row.id}">Delete</button>
                    `;
                }
            }
        ],
        "columnDefs":[{ "className": "dt-center", "targets": "_all" }]
    });

    // Auto-fill category, language and hidden category_id
    $("#movieName").change(function(){
        var selected = $(this).find(':selected');
        $("#category").val(selected.data('category'));
        $("#language").val(selected.data('language'));
        $("#categoryId").val(selected.data('category_id'));
    });

    // Add button
    $(document).on("click",".open-add",function(){
        $("#modalTitle").text("Add Movie");
        $("#movieForm").attr("action","<?= base_url('movie/add') ?>");
        $("#movieName").val("");
        $("#category").val("");
        $("#language").val("");
        $("#categoryId").val("");
        $("#actorName").val("");
        $("#directorName").val("");
        $("#description").val("");
        $("#statusDiv").hide();
    });

    // Edit button
    $(document).on("click",".open-edit",function(){
        var id = $(this).data("id");
        $("#modalTitle").text("Edit Movie");
        $("#movieForm").attr("action","<?= base_url('movie/edit/') ?>"+id);
        $("#movieName").val($(this).data("movie_name"));
        $("#category").val($(this).data("category"));
        $("#language").val($(this).data("language"));
        $("#categoryId").val($(this).data("category_id"));
        $("#actorName").val($(this).data("actor"));
        $("#directorName").val($(this).data("director"));
        $("#description").val($(this).data("description"));
        $("#status").val($(this).data("status"));
        $("#statusDiv").show();
    });

    // Delete
    $(document).on("click",".delete-btn",function(){
        var id = $(this).data("id");
        Swal.fire({
            title: 'Are you sure?',
            text: "This movie will be soft deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if(result.isConfirmed){
                $.ajax({
                    url: "<?= base_url('movie/delete/') ?>"+id,
                    type: "POST",
                    success: function(){ table.ajax.reload(null,false); Swal.fire('Deleted!','Movie has been deleted.','success'); },
                    error: function(){ Swal.fire('Error!','Something went wrong.','error'); }
                });
            }
        });
    });
});
</script>
