@extends('layouts.app')

@section('content')

<h2>Blade Assignment</h2>

<hr>



<h3>Username</h3>

<p>{{ $username }}</p>

<hr>



<h3>Fruits</h3>

<ul>

@foreach($fruits as $fruit)

<li>{{ $fruit }}</li>

@endforeach

</ul>

<hr>

@if($isAdmin)

<h3>Welcome, Admin</h3>

@endif

<hr>


<h3>Numbers 1 to 10</h3>

@for($i=1; $i<=10; $i++)

{{ $i }} <br>

@endfor

<hr>



<h3>User Role</h3>

@switch($role)

@case('admin')

<p>Admin Panel</p>

@break

@case('editor')

<p>Editor Panel</p>

@break

@default

<p>Guest User</p>

@endswitch

<hr>



<h3>Product Details</h3>

@foreach($product as $key => $value)

<p>

<strong>{{ $key }}</strong> :

{{ $value }}

</p>

@endforeach

@endsection