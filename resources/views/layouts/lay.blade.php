<!DOCTYPE html>
<html>

<head>
    <title>GTA</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Footer link added -->
    <link href="{{asset('css/footer.css')}}" rel="stylesheet">
    <!-- Side bar -->
    <link href="{{asset('css/sidebar.css')}}" rel="stylesheet">
    <!-- Header bar -->
    <link href="{{asset('css/header.css')}}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
    :root {
        --sidebar-color: #d9fdff;
        --header-color: #5f9fff;
    }

    body {
        overflow-x: hidden;
        background-color: #f4f6f9;
    }

    /* Sidebar */
    .sidebar {
        height: 100vh;
        width: 250px;
        position: fixed;
        top: 0;
        left: 0;
        background-color: var(--sidebar-color);
        padding-top: 20px;
        transition: all 0.3s ease;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
    }

    .sidebar a {
        padding: 12px 20px;
        display: block;
        color: #0d3b66;
        text-decoration: none;
        font-weight: 500;
    }

    .sidebar a:hover {
        background-color: rgba(0, 0, 0, 0.1);
    }

    .sidebar.hide {
        margin-left: -250px;
    }

    /* MAIN CONTENT (IMPORTANT) */
    .main-content {
        margin-left: 250px;
        transition: all 0.3s ease;

        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }

    .main-content.full {
        margin-left: 0;
    }

    /* Header */
    .top-navbar {
        height: 60px;
        background-color: var(--header-color);
        color: white;
        display: flex;
        align-items: center;
        padding: 0 20px;
        justify-content: space-between;
    }

    /* Footer */
    .footer-bar {
        height: 50px;
        background-color: var(--header-color);
        color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 20px;
        margin-top: 10px;
    }
    </style>
</head>

<body>

    @include('component.sidenav')

    <div class="main-content">

        @include('component.header')

        <!-- IMPORTANT -->
        <div class="flex-grow-1 d-flex flex-column">
            @yield('content')
        </div>

        @include('component.footer')

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    

    <script>
    function toggleSidebar() {
        document.querySelector(".sidebar").classList.toggle("hide");
        document.querySelector(".main-content").classList.toggle("full");
    }
    </script>

</body>

</html>