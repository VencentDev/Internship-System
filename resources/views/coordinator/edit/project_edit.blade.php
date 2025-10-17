<!DOCTYPE html>
<!-- Website - www.codingnepalweb.com -->
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internship System</title>
    <link rel="stylesheet" href="<?php echo asset('css/admin/adminEdit.css')?>">
    <!-- Fontawesome CDN Link For Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" />
  </head>
  <body>
    <form action="{{ route('projects.update', $project->proj_id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
      <h2>Edit Project</h2>
      <div class="form-group fullname">
        <label for="proj_name">Project Name</label>
        <input type="text" id="proj_name" name="proj_name" placeholder="Enter project name" value="{{ $project->proj_name }}">
      </div>
      <div class="form-group email">
        <label for="image">Current Image</label>
        <img src="{{ asset('images/' . $project->image) }}" alt="{{ $project->proj_name }}">
        <label for="image">Upload Image</label>
        <input type="file" id="image" name="image">
      </div>

      <div class="form-group submit-btn">
        <input class="btn-edit" type="submit" value="Update">
        <button class="btn-cancel" type="button" onclick="window.location.href='{{ url()->previous() }}'">Cancel</button>
      </div>
    </form>

    <script src="script.js"></script>
  </body>
</html>
