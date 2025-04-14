@extends('admin.page')

@section('index')



<div style="height: 100vh;width: 100wh" class="d-flex justify-content-center align-items-center flex-column" style="z-index: 2!important">


    <div style="max-height: 98%;max-width: 98%;width: 850px;z-index: 3;" class="page-install-1 rounded-2 p-3 d-flex justify-content-center align-items-center">

        <!-- From Uiverse.io by Rudra-M1 -->
<div class="form-container shadow">
    <p class="title">Login Admin</p>
    <form class="form" action="{{route('admin.panel', ['token' => myAdmin()->token])}}" method="post">
        @csrf
      <div class="input-group">

        <label for="username">Username</label>
        <input type="text" name="username" id="username" placeholder="" />
      </div>
      <div class="input-group">
        <label for="password">Password</label>
        <input type="password" name="password" id="password" placeholder="" />
      </div>
      <button type="submit" class="sign my-2">Sign in</button>
    </form>

  </div>


    </div>

</div>

@endsection