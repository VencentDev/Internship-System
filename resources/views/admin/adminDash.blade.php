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
                       <a href="home" class="active">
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
                       <a href="coordinators">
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
<select name="sort" id="sort">
    <option value="id">ID</option>
    <option value="name">Name</option>
</select>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $('#sort').change(function() {
        var sortType = $(this).val();
        $.get('/sortData', { sort: sortType }, function(data) {
            // Clear the table
            $('tbody').empty();

            // Add the sorted data to the table
            $.each(data, function(i, user) {
                $('tbody').append(`
                    <tr>
                        <td>${user.id}</td>
                        <td>
                            <div class="client">
                                <div class="client-info">
                                    <h4>${user.name}</h4>
                                </div>
                            </div>
                        </td>
                        <td>${user.email}</td>
                        <td>${user.role}</td>
                        <td>${user.created_at}</td>
                        <td>
                            <div class="actions">
                                <a href="/users/${user.id}/edit" class="btn-edit"><span class="las la-pen"></span></a>
                                <form action="/users/${user.id}" method="POST">
                                    <input type="hidden" name="_token" value="${$('meta[name="csrf-token"]').attr('content')}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="btn-delete"><span class="las la-trash"></span></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `);
            });
        });
    });
</script>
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
                                @foreach($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>
                                        <div class="client">
                                            <div class="client-info">
                                                <h4>{{ $user->name }}</h4>
                                            </div>
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->role }}</td>
                                    <td>{{ $user->created_at }}</td>
                                    <td>
                                        <div class="actions">
                                            <a href="{{ route('users.edit', $user->id) }}" class="btn-edit"><span class="las la-pen"></span></a>

                                            <form action="{{ route('users.destroy', $user->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-delete"><span class="las la-trash"></span></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>

        </main>

    </div>
</body>
</html>
