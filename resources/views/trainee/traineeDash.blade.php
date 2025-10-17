<!DOCTYPE html>
    <html lang="en">
    <head>
      <title>Internship System</title>
      <link rel="stylesheet" href="<?php echo asset('css/trainee/traineeDash.css')?>">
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
                    <a href="{{ route('trainee.projects.show', $project->proj_id) }}" class="btn1"><i class="fa-solid fa-eye"></i></a>
                </div>
                @endforeach
            </div>

        </div>


    </section>



    </div>

  </div>

        </section>
      </div>

    </body>
    </html></span>
