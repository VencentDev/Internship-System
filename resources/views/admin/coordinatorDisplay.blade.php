<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
    <title>Internship System</title>
    <link rel="stylesheet" href="<?php echo asset('css/admin/adminDash.css')?>">
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
</head>
<body>
   <input type="checkbox" id="menu-toggle">
    <div class="sidebar">
        <div class="side-header">
            <h3>M<span>odern</span></h3>
        </div>

        <div class="side-content">
            <div class="profile">
                <div class="profile-img bg-img" style="background-image: url(img/3.jpeg)"></div>
                <h4>Admin</h4>
            </div>

            <div class="side-menu">
                <ul>
                    <li>
                       <a href="home" >
                            <span class="las la-home"></span>
                            <small>Dashboard</small>
                        </a>
                    </li>
                    <li>
                       <a href="trainees" >
                            <span class="las la-user-alt" class="active"></span>
                            <small>Trainees</small>
                        </a>
                    </li>
                    <li>
                       <a href="coordinators" class="active">
                            <span class="las la-user-tie"></span>
                            <small>Coordinators</small>
                        </a>
                    </li>
                    <li>
                       <a href="admins">
                            <span class="las la-id-badge"></span>
                            <small>Admins</small>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="main-content">

        <header>
            <div class="header-content">
                <label for="menu-toggle">
                    <span class="las la-bars"></span>
                </label>

                <div class="header-menu">


                    <div class="user">
                        <div class="bg-img" style="background-image: url(img/1.jpeg)"></div>

                        <span class="las la-power-off"></span>
                        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <span> {{ __('Logout') }}</span>
                        </a>

                     <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                         @csrf
                     </form>
                    </div>
                </div>
            </div>
        </header>


        <main>

            <div class="page-header">
                <h1>Dashboard</h1>
                <small>Home / Dashboard</small>
            </div>

            <div class="page-content">

                <div class="records table-responsive">

                    <div class="record-header">
                        <div class="add">
                            <span>Sort By</span>
                            <select name="" id="">
                                <option value="">ID</option>
                                <option value="">Name</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <table width="100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th> USER</th>
                                    <th> EMAIL</th>
                                    <th> ROLE</th>
                                    <th> Created</th>
                                    <th> ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($coordinators as $coordinator)
                                <tr>
                                    <td>{{ $coordinator->id }}</td>
                                    <td>
                                        <div class="client">
                                            <div class="client-info">
                                                <h4>{{ $coordinator->name }}</h4>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $coordinator->email }}</td>
                                    <td>{{ $coordinator->role }}</td>
                                    <td>{{ $coordinator->created_at }}</td>
                                    <td>
                                        <div class="actions">
                                            <a class="btn_delete"><span class="las la-pen"></span></a>

                                            <form action="{{ route('users.destroy', $coordinator->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete"><span class="las la-trash"></span></button>
                                            </form>

                                        </div>
                                    </td>
                                    @endforeach
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>

        </main>

    </div>
</body>
</html>
