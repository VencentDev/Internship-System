<!DOCTYPE html>
    <html lang="en">
    <head>
      <title>Internship System</title>
      <link rel="stylesheet" href="<?php echo asset('css/coordinator/uploaded.css')?>">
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
              <li><a href="{{ route('coordinator.coordinatorDash') }}">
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
    <input type="radio" name="uploaded" id="tab1" aria-controls="uploaded" checked>
    <label for="tab1">Classwork</label>
    <!-- Tab 2 -->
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


      <section id="uploaded" class="tab-panel">
        <div class="records table-responsive">

            <div class="record-header">
                <div class="add">
                    <a href="{{ url()->previous() }}" class="btn btn-primary"><i class="fa-solid fa-arrow-left"></i></a>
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
