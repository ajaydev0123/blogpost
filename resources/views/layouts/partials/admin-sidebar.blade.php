{{-- Ismein aapka diya gaya sidebar ka code hai --}}
<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-house-door-fill"></i>
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}"
                    href="{{ route('admin.posts.index') }}">
                    <i class="bi bi-file-earmark-post-fill"></i>
                    Manage Posts
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                    href="{{ route('admin.categories.index') }}">
                    <i class="bi bi-tags-fill"></i>
                    Manage Categories
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.tags.*') ? 'active' : '' }}"
                    href="{{ route('admin.tags.index') }}">
                    <i class="bi bi-tag-fill"></i>
                    Manage Tags
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.comments.*') ? 'active' : '' }}"
                    href="{{ route('admin.comments.index') }}">
                    <i class="bi bi-chat-left-text-fill"></i>
                    Manage Comments
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.blogs.*') ? 'active' : '' }}"
                    href="{{ route('admin.blogs.index') }}">
                    <i class="bi bi-chat-left-text-fill"></i>
                    Manage Blog
                </a>
            </li>
        </ul>

        <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-4 mb-1">
            <span>Frontend</span>
        </h6>
        <ul class="nav flex-column mb-2">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}" target="_blank">
                    <i class="bi bi-globe"></i>
                    View Website
                </a>
            </li>
        </ul>
    </div>
</nav>
