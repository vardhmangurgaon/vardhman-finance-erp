<div class="topbar">

    <div class="d-flex justify-content-between align-items-center">

        <div>

            <h4 class="mb-0">
                <i class="fa fa-chart-line text-primary"></i>
                VARDHMAN FINANCE ERP
            </h4>

            <small class="text-muted">
                Finance & Collection Management System
            </small>

        </div>

        <div class="d-flex align-items-center">

            {{-- Search (Temporary) --}}
            <form action="{{ url('/') }}"
                  method="GET"
                  class="d-flex me-3">

                <input
                    type="text"
                    name="q"
                    class="form-control"
                    placeholder="Global Search (Coming Soon)"
                    disabled>

                <button
                    type="submit"
                    class="btn btn-primary ms-2"
                    disabled>

                    <i class="fa fa-search"></i>

                </button>

            </form>

            {{-- Date --}}
            <span class="badge bg-primary fs-6">

                <i class="fa fa-calendar"></i>

                {{ now()->format('d M Y') }}

            </span>

        </div>

    </div>

</div>