@extends('layouts.app')

@section('style')
<link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/jquery-toast-plugin/dist/jquery.toast.min.css">

<style>
     #example {
        text-align: left; /* aligns all text in the table */
    }
    #example th,
    #example td {
        text-align: left;
    }
    .status_design{
     padding: 6px 10px;
    font-size: 13px;
    border-radius: 100px;
    color: white;
    font-weight: 500;
    }
</style>

@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">

      <div class="col-md-12 mb-4 text-center">
          <h4>Task Details</h4>
        </div>
        <div class="col-md-12 mb-4 text-end">
           <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" onclick="form_reset()" data-bs-target="#CreateandUpdate">
  Add
</button>


        </div>
<div class="col-md-12">
    <table id="example" class="display" style="width:100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>User Name</th>
            <th>Project</th>
            <th>Task</th>
            <th>Status</th>
            <th>Due Date</th>
            <th>User Updated Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>
</div>



    </div>
</div>




<!-- Modal -->
<div class="modal fade" id="CreateandUpdate" tabindex="-1" aria-labelledby="CreateandUpdateLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="CreateandUpdateLabel">Task <span class="title"></span></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="projectForm">
      <div class="modal-body">
        
            <div class="row">

               @php
  $projects=DB::table('project')->orderby('id','desc')->get(); 
  $users=DB::table('users')->orderby('id','desc')->where('role',0)->get(); 

    @endphp

     <div class="col-md-12">
                
                <label class="form-label">Users</label>
  <select id="user_id" name="user_id" required class="form-control">
    <option value="">--Select--</option>
   
    @foreach($users as $val)
    <option value="{{$val->id}}">{{$val->name}}</option>
    @endforeach
  </select>
                </div>

               <div class="col-md-12 mt-2">
                
                <label class="form-label">Project</label>
  <select id="project_id" name="project_id" required class="form-control">
    <option value="">--Select--</option>
   
    @foreach($projects as $val)
    <option value="{{$val->id}}">{{$val->project}}</option>
    @endforeach
  </select>
                </div>

                <div class="col-md-12 mt-2">
                <label class="form-label">Task</label>
    <input type="text" class="form-control" required name="task" id="task">
                </div>

                 <div class="col-md-12 mt-2">
                <label class="form-label">Due Dates</label>
    <input type="date" class="form-control" min="{{date('Y-m-d')}}" required name="due_date" id="due_dates">
                </div>
            </div>
       
      </div>
      <div class="modal-footer">
        <input type="hidden" name="edit_id" id="edit_id">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-success"><span class="title"></span></button>
      </div>
       </form>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="DeleteModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Task Delete</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="DeleteForm">
      <div class="modal-body">
            <div>Are you sure you want to delete this Task?</div>
      </div>
      <div class="modal-footer">
        <input type="hidden" name="edit_id" id="delete_id">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-danger">Delete</button>
      </div>
       </form>
    </div>
  </div>
</div>


@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-toast-plugin/dist/jquery.toast.min.js"></script>

<script src="{{url('/assets/task.js')}}">



</script>

@endsection
