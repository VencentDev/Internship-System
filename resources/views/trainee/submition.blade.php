<!DOCTYPE html>
    <html lang="en">
    <head>
      <title>Internship System</title>
      <link rel="stylesheet" href="<?php echo asset('css/trainee/tasks.css')?>">
      <!-- Font Awesome Cdn Link -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    </head>
    <body>

      <div class="container">

        <nav>
          <div class="navbar">
            <div class="logo">
              <h1>Coordinator</h1>
            </div>
            <ul>
              <li><a href="{{ route('trainee.traineeDash') }}">
                <i class="fas fa-user"></i>
                <span class="nav-item">Home</span>
            </a>
              </li>
              <li>
                <a class="logout" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                      <span class="nav-item"> {{ __('Logout') }}</span>
                  </a>


           <form id="logout-form" action="{{ route('logout') }}" method="POST" class="form-logout">
               @csrf
           </form>
        </li>
            </ul>
          </div>
        </nav>

        <section class="main">
<div class="tabset">
    <!-- Tab 1 -->
    <input type="radio" name="tabset" id="tab1" aria-controls="submit" checked>
    <label for="tab1">Submit Task</label>
    <!-- Tab 2 -->
    <input type="radio" name="tabset" id="tab2" aria-controls="submitted">
    <label for="tab2">Submitted File</label>
    <!-- Tab 3 -->

    <div class="job_card1">
        <div class="job_details1">
          <div class="text1">
            <h2>{{ $assignment->assignment_name }}</h2>
            <span>{{ $assignment->description }}</span>
          </div>
        </div>
        <div class="job_salary">
          <h4>Due-Date: </h4>
          <span>{{ $assignment->due_date }}</span>
        </div>
      </div>
      @if (session('success'))
      <div class="alert alert-success" role="alert">
          {{ session('success') }}
      </div>
  @endif
    <div class="tab-panels">


      <section id="submit" class="tab-panel">
        <div class="body">
            <form action="{{ route('assignments.submit', $assignment->assignment_id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="proj_id" value="">
                <h2>Create Assignment</h2>

                <div class="form-group">
                    <label for="task_name">Task Name</label>
                    <input type="text" id="task_name" name="task_name">
                </div>

                <div class="form-group">
                    <label for="filetask">Upload File</label>
                    <input type="file" id="filetask" name="filetask">
                </div>
                <div class="form-group submit-btn">
                    <input type="submit" value="Submit">
                </div>
            </form>
        </div>
    </section>


      <section id="submitted" class="tab-panel">
        <div class="records table-responsive">

            <div class="record-header">
                <div class="add">
                    <span>Entries</span>
                    <select name="" id="">
                        <option value="">ID</option>
                    </select>
                </div>

            </div>

            <div>

                <table width="100%">
                    <thead>
                        <tr>
                            <th>File</th>
                            <th>Task Name</th>
                            <th>Trainee</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    @foreach($submittedTasks as $submittedTask)
                    <tbody>
                        <tr>
                            <td> <a href="{{ asset('storage/' . $submittedTask->file_path) }}" target="_blank">View File</a></td>
                            <td>{{ $submittedTask->task_name }}</td>
                            <td>
                                <div class="client">
                                    <div class="client-info">
                                        {{ $submittedTask->trainee->name }}
                                    </div>
                                </div>
                            </td>
                            <td>{{ $submittedTask->trainee->email }}</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('submittedTasks.edit', $submittedTask->id) }}"><i class="fa-solid fa-pencil"></i></a>
                                    <form class="form-delete" action="{{ route('submittedTasks.destroy', $submittedTask->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    </tbody>
                    @endforeach
                </table>

            </div>

        </div>

      </section>

    </div>

  </div>



        </section>
      </div>

    </body>
    </html>
