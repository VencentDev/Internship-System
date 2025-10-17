<!DOCTYPE html>
    <html lang="en">
    <head>
      <title>Internship System</title>
      <link rel="stylesheet" href="<?php echo asset('css/coordinator/activities.css')?>">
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
            <!--

  Radio version of tabs.

  Requirements:
  - not rely on specific IDs for CSS (the CSS shouldn't need to know specific IDs)
  - flexible for any number of unkown tabs [2-6]
  - accessible

  Caveats:
  - since these are checkboxes the tabs not tab-able, need to use arrow keys

  Also worth reading:
  http://simplyaccessible.com/article/danger-aria-tabs/
-->

<div class="tabset">
    <!-- Tab 1 -->
    <input type="radio" name="tabset" id="tab1" aria-controls="tasks" checked>
    <label for="tab1">Assignments</label>
    <!-- Tab 2 -->
    <input type="radio" name="tabset" id="tab2" aria-controls="trainees">
    <label for="tab2">Trainees</label>
    <!-- Tab 3 -->
    <input type="radio" name="tabset" id="tab3" aria-controls="addAssignment">
    <label for="tab3">Create Assignments</label>

    <input type="radio" name="tabset" id="tab4" aria-controls="addtrainee">
    <label for="tab4">Add Trainee</label>

    <div class="job_card1">
        <div class="job_details1">
          <div class="img1">
            <img class="img2" src="{{ asset('images/' . $project->image) }}" alt="{{ $project->proj_name }}">
          </div>
          <div class="text1">
            <h2>{{ $project->proj_name }}</h2>
            <span>{{ $project->coordinator->name }}</span>
          </div>
        </div>
      </div>

    <div class="tab-panels">


      <section id="tasks" class="tab-panel">
        <div class="main-body">
            <h1>Tasks</h1>

        @foreach($assignments as $assignment)
          <div class="job_card">
            <div class="job_details">
              <div class="text">
                <a href="{{ route('assignments.edit', $assignment->assignment_id) }}" class="btn-edit"><i class="fa-solid fa-pencil"></i></a>
                <form class="form-delete" action="{{ route('assignments.destroy', $assignment->assignment_id) }}" method="POST" class="form-delete">
                    @csrf
                    @method('DELETE')
                    <button type="submit"><i class="fa-solid fa-trash"></i></button>
                </form>
                <a href="{{ route('coordinator.assignments.show', $assignment->assignment_id) }}">
                    <i class="fa-solid fa-eye"></i>
                </a>
                <h2>{{ $assignment->assignment_name }}</h2>

                <span>{{ $assignment->description }}</span>
              </div>
            </div>
            <div class="job_salary">
              <h4>Due-Date: </h4>
              <span>{{ $assignment->due_date }}</span>
            </div>
          </div>
          @endforeach

        </div>
    </section>


      <section id="trainees" class="tab-panel">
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
                            <th>ID</th>
                            <th> Trainee</th>
                            <th>Email</th>
                            <th></th>
                            <th></th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    @foreach($project->trainees as $trainee)
                    <tbody>
                        <tr>
                            <td>#5033</td>
                            <td>
                                <div class="client">
                                    <div class="client-info">
                                        <h4>{{ $trainee->name }}</h4>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $trainee->email }}</td>
                            <td></td>
                            <td></td>
                            <td>
                                <div class="actions">
                                    <form class="form-delete" method="POST" action="{{ route('project.removeTrainee', $project) }}">
                                        @csrf
                                        <input type="hidden" name="user_id" value="{{ $trainee->id }}">
                                        <button type="submit"><i class="fa-solid fa-trash"></i></button>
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


      <section id="addAssignment" class="tab-panel">
        <div class="body">
            <form action="{{route('assignments.store')}}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="proj_id" value="{{ $project->proj_id }}">
                <h2>Create Assignment</h2>
                <div class="form-group">
                    <label for="assignment_name">Assignment Name</label>
                    <input type="text" id="assignment_name" name="assignment_name" placeholder="Enter assignment name">
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                     <textarea type="text" id="description" name="description" placeholder="Enter description"></textarea>
                </div>
                <div class="form-group">
                    <label for="due_date">Due Date</label>
                    <input type="date" id="due_date" name="due_date">
                </div>
                <div class="form-group submit-btn">
                    <input type="submit" value="Submit">
                </div>
            </form>
        </div>
      </section>

      <section id="addtrainee" class="tab-panel">
        <div class="body"><form action="{{ route('projects.addTrainee', $project->proj_id) }}" method="POST">
                @csrf
                <h2>Add Trainee</h2>
                <div class="form-group">
                    <label for="user_id">Select Trainee:</label>
                    <select name="user_id" id="user_id">
                        @foreach($trainees as $trainee)
                            <option value="{{ $trainee->id }}">{{ $trainee->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group submit-btn">
                    <input type="submit" value="Add Trainee">
                </div>
            </form>
        </div>
      </section>
    </div>

  </div>



        </section>
      </div>

    </body>
    </html></span>
