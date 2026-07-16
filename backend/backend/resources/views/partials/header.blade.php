<nav class="navbar navbar-expand-lg bg-white shadow-sm">

    <div class="container-fluid">

        <div>

            <h3 class="mb-0 text-primary fw-bold">
                VARDHMAN FINANCE ERP
            </h3>

            <small class="text-muted">
                Finance Management System
            </small>

        </div>

        <div class="d-flex align-items-center">

            <div class="me-4 text-end">

                <strong>

                    {{ now()->format('d M Y') }}

                </strong>

                <br>

                <small class="text-muted">

                    {{ now()->format('l') }}

                </small>

            </div>

            @auth

            <div class="dropdown">

                <button
                    class="btn btn-outline-primary dropdown-toggle"
                    data-bs-toggle="dropdown">

                    <i class="fa fa-user"></i>

                    {{ Auth::user()->name }}

                </button>

                <ul class="dropdown-menu dropdown-menu-end">

                    <li>

                        <a class="dropdown-item" href="{{ route('profile.edit') }}">

                            <i class="fa fa-user-gear"></i>

                            Profile

                        </a>

                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>

                        <form method="POST" action="{{ route('logout') }}">

                            @csrf

                            <button class="dropdown-item">

                                <i class="fa fa-right-from-bracket"></i>

                                Logout

                            </button>

                        </form>

                    </li>

                </ul>

            </div>

            @endauth

        </div>

    </div>

</nav>