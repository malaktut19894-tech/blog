@extends('admin.layout.app')
@section('content')
    <div>
      <h1>user name : {{$user->name}}</h1>
      <h2>user email : {{$user->email}}</h2>
      <h2>user type : {{$user->type}}</h2>
      <h3>created date : {{$user->created_at->format('l d M Y - h:i A')}}</h3>
      <h3>update date : {{$user->updated_at->format('l d M Y - h:i A')}}</h3>
    </div>
@endsection
