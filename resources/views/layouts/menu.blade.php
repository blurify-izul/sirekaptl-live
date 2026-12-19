@section('menu')
    @if(auth()->user()->user_type == 'admin')
        @include('layouts.menus.menu-admin')
    @elseif(auth()->user()->user_type == 'public')
        @include('layouts.menus.menu-public')
    @elseif(auth()->user()->user_type == 'officer')
        @include('layouts.menus.menu-officer')
    @endif
@endsection