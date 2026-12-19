<style>
.page-skeleton {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: flex;
    background: #fff;
}

.skeleton-sidebar {
    width: 250px;
    padding: 25px 20px;
    border-right: 1px solid #eee;
}

.skeleton-content {
    flex: 1;
    padding: 30px;
}

.skeleton {
    background: #e9ecef;
    border-radius: 5px;
    position: relative;
    overflow: hidden;
}

.skeleton::after {
    content: "";
    position: absolute;
    inset: 0;

    transform: translateX(-100%);

    background: linear-gradient(
        90deg,
        transparent,
        rgba(255,255,255,.6),
        transparent
    );

    animation: skeleton-shimmer 1.4s infinite;
}

@keyframes skeleton-shimmer {
    100% {
        transform: translateX(100%);
    }
}

.skeleton-logo {
    width: 140px;
    height: 30px;
    margin-bottom: 35px;
}

.skeleton-menu {
    width: 90%;
    height: 16px;
    margin-bottom: 22px;
}

.skeleton-header {
    width: 100%;
    height: 60px;
    margin-bottom: 30px;
}

.skeleton-title {
    width: 220px;
    height: 25px;
    margin-bottom: 25px;
}

.skeleton-row {
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
}

.skeleton-card {
    flex: 1;
    height: 100px;
}

.skeleton-table {
    width: 100%;
    height: 300px;
}
.page-skeleton {
    opacity: 1;
    transition: opacity .25s ease;
}

.page-skeleton.hide {
    opacity: 0;
    pointer-events: none;
}

.menu-icon-wrapper {
    position: relative;
    display: inline-flex;
}

.menu-icon-wrapper .alert-badge {
    position: absolute;
    top: -4px;
    right: -4px;
    color: #ef4d56 !important;
    border-radius: 50%;
    background-color: #ef4d56;
    padding: 3px;
    border: solid 2px #fff;
}
</style>

<div id="pageSkeleton" class="page-skeleton">
    <div class="skeleton-sidebar">
        <div class="skeleton skeleton-logo"></div>

        <div class="skeleton skeleton-menu"></div>
        <div class="skeleton skeleton-menu"></div>
        <div class="skeleton skeleton-menu"></div>
        <div class="skeleton skeleton-menu"></div>
        <div class="skeleton skeleton-menu"></div>
    </div>

    <div class="skeleton-content">

        <div class="skeleton skeleton-header"></div>

        <div class="skeleton skeleton-title"></div>

        <div class="skeleton-row">
            <div class="skeleton skeleton-card"></div>
            <div class="skeleton skeleton-card"></div>
            <div class="skeleton skeleton-card"></div>
        </div>

        <div class="skeleton skeleton-table"></div>

    </div>
</div>

<script>
    var allowedFileExtensions = @json(config('upload.allowed_extensions'));
    var assets = "{{ asset('assets') }}";
    var site_url = "{{url('/')}}";
</script>