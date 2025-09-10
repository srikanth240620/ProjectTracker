@extends('layouts.app')

@section('style')
<style>
     .card {
    transition: all 0.3s ease;
  }
  .card:hover {
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15) !important;
    transform: translateY(-5px);
  }
</style>
@endsection
@section('content')
<div class="container">
   
 <div class="row mt-3">
      <!-- Total Users -->
     
       @if(auth()->user()->role==1)

      <div class="col-md-3">
        <a href="{{url('project')}}" class="text-decoration-none">
        <div class="card shadow border-0 rounded-3">
            <div class="p-4">
              <h6 class="mb-1 text-muted">Total Projects</h6>
              <h4 class="mb-0 fw-bold text-body">{{$project}}</h4>
            </div>
        </div>
        </a>
      </div>
      @endif

       <div class="col-md-3">
        <a href="{{auth()->user()->role==1 ? url('task'):url('user-task'); }}" class="text-decoration-none">
        <div class="card shadow border-0 rounded-3">
            <div class="p-4">
              <h6 class="mb-1 text-muted">Done Task</h6>
              <h4 class="mb-0 fw-bold text-body">{{$task->done_count??0}}</h4>
            </div>
        </div>
        </a>
      </div>


      <div class="col-md-3">
        <a href="{{auth()->user()->role==1 ? url('task'):url('user-task'); }}" class="text-decoration-none">
        <div class="card shadow border-0 rounded-3">
            <div class="p-4">
              <h6 class="mb-1 text-muted">Pending Task</h6>
              <h4 class="mb-0 fw-bold text-body">{{$task->pending_count??0}}</h4>
            </div>
        </div>
        </a>
      </div>

      <div class="col-md-3">
        <a href="{{auth()->user()->role==1 ? url('task'):url('user-task'); }}" class="text-decoration-none">
        <div class="card shadow border-0 rounded-3">
            <div class="p-4">
              <h6 class="mb-1 text-muted">Overdue Task</h6>
              <h4 class="mb-0 fw-bold text-body">{{$task->due_count??0}}</h4>
            </div>
        </div>
        </a>
      </div>

      
    </div>




</div>
@endsection
