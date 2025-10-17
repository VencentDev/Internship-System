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
    <form action="{{ route('submittedTasks.update', $submittedTask->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
      <h2>Edit Submitted File</h2>

      <div class="form-group date">
        <label for="task_name">Due Date</label>
        <input type="task_name" id="task_name" name="task_name" value="{{ $submittedTask->task_name }}">
      </div>

      <div class="form-group fullname">
        <label for="filetask">Upload New File</label>
        <input type="file" id="filetask" name="filetask">
      </div>


      <div class="form-group submit-btn">
        <input class="btn-edit" type="submit" value="Update Submitted File">
        <button class="btn-cancel" type="button" onclick="window.location.href='{{ url()->previous() }}'">Cancel</button>
      </div>

    </form>

    <script src="script.js"></script>
  </body>
</html>
