<!DOCTYPE html>
    <html lang="en">
    <head>
      <title>Internship System</title>
      <link rel="stylesheet" href="<?php echo asset('css/coordinator/coordinatorDash.css')?>">
      <!-- Font Awesome Cdn Link -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    </head>
    <body>
      <div class="container">
        <nav>
          <div class="navbar">
            <div class="logo">
              <h1>coordinator</h1>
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
    <input type="radio" name="tabset" id="tab1" aria-controls="marzen" checked>
    <label for="tab1">Projects</label>
    <!-- Tab 2 -->
    <input type="radio" name="tabset" id="tab2" aria-controls="rauchbier">
    <label for="tab2">Create Project</label>
    <!-- Tab 3 -->

    <div class="tab-panels">


      <section id="marzen" class="tab-panel">
        <div class="container1">

            <h1 class="heading1">Projects</h1>

            <div class="box-container1">
                @foreach($projects as $project)
                <div class="box1">
                    <img src="{{ asset('images/' . $project->image) }}" alt="{{ $project->proj_name }}">
                    <h3>{{ $project->proj_name }}</h3>
                    <p>{{ $project->coordinator->name }}</p>
                    <a href="{{ route('projects.show', $project->proj_id) }}" class="btn1"><i class="fa-solid fa-eye"></i></a>
                    <a href="{{ route('projects.edit', $project->proj_id) }}" class="btn1-edit"><i class="fa-solid fa-pencil"></i></a>
                    <form class="form-delete" action="{{ route('projects.destroy', $project->proj_id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn1-delete"><i class="fa-solid fa-trash"></i></button>
                    </form>
                </div>
                @endforeach
            </div>

        </div>


    </section>


      <section id="rauchbier" class="tab-panel">
        <div class="body">
            <form action="{{ route('projects.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <h2>Add Project</h2>
                <div class="form-group">
                    <label for="proj_name">Project Name</label>
                    <input type="text" id="proj_name" name="proj_name" placeholder="Enter project name">
                </div>
                <div class="form-group">
                    <label for="image">Upload Image</label>
                    <input type="file" id="image" name="image">
                </div>
                <div class="form-group submit-btn">
                    <input type="submit" value="Submit">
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
