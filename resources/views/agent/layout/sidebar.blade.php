
@php
 $id = Auth::user()->id;
 $agentId = App\Models\User::find($id);
 $status = $agentId->status;
 @endphp

<nav class="sidebar">
    <div class="sidebar-header">
        <a href="#" class="sidebar-brand">
            Agent<span>Dashboard</span>
        </a>
        <div class="sidebar-toggler not-active">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
    <div class="sidebar-body">
        <ul class="nav">
            <li class="nav-item nav-category">Main</li>
            <li class="nav-item">
                <a href="dashboard.html" class="nav-link">
                    <i class="link-icon" data-feather="box"></i>
                    <span class="link-title">Dashboard</span>
                </a>
            </li>
            @if($status === 'active')
            <li class="nav-item nav-category">RealEstate</li>


            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#property" role="button"
                    aria-expanded="false" aria-controls="property">
                    <i class="link-icon" data-feather="mail"></i>
                    <span class="link-title">Property  </span>
                    <i class="link-arrow" data-feather="chevron-down"></i>
                </a>
                <div class="collapse" id="property">
                    <ul class="nav sub-menu">
                        <li class="nav-item">
                            <a href="{{ route('agent.all.property') }}" class="nav-link">All Property</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('agent.add.property') }}" class="nav-link">Add Property</a>
                        </li>


                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="collapse" href="#package" role="button"
                    aria-expanded="false" aria-controls="package">
                    <i class="link-icon" data-feather="mail"></i>
                    <span class="link-title">Buy Package  </span>
                    <i class="link-arrow" data-feather="chevron-down"></i>
                </a>
                <div class="collapse" id="package">
                    <ul class="nav sub-menu">
                        <li class="nav-item">
                            <a href="{{ route('buy.package') }}" class="nav-link">All Package</a>
                        </li>
                       
                        <li class="nav-item">
                            <a href="{{ route('package.history') }}" class="nav-link">Package History</a>
                        </li>
                       
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <a href="{{ route('agent.property.message') }}" class="nav-link">
                  <i class="link-icon" data-feather="calendar"></i>
                  <span class="link-title">Property Message </span>
                </a>
              </li>



            <li class="nav-item">
            <a href="{{ route('agent.schedule.request') }}" class="nav-link">
              <i class="link-icon" data-feather="calendar"></i>
              <span class="link-title">Schedule Request </span>
            </a>
          </li>

            <li class="nav-item">
            <a href="{{ route('agent.live.chat') }}" class="nav-link">
              <i class="link-icon" data-feather="calendar"></i>
              <span class="link-title">Live Chat </span>
            </a>
            </li>


    
            @else

            @endif
            
        </ul>
    </div>
</nav>
<nav class="settings-sidebar">
    <div class="sidebar-body">
        <a href="#" class="settings-sidebar-toggler">
            <i data-feather="settings"></i>
        </a>
        <div class="theme-wrapper">
            <h6 class="mb-2 text-muted">Light Theme:</h6>
            <a class="theme-item" href="../demo1/dashboard.html">
                <img src="../assets/images/screenshots/light.jpg" alt="light theme">
            </a>
            <h6 class="mb-2 text-muted">Dark Theme:</h6>
            <a class="theme-item active" href="../demo2/dashboard.html">
                <img src="../assets/images/screenshots/dark.jpg" alt="light theme">
            </a>
        </div>
    </div>
</nav>
