@extends('layouts.app')


@section('content')


<div class="page-wrapper">

       <div class="row page-titles">

              <div class="col-md-5 align-self-center">

                     <h3 class="text-themecolor">{{trans('lang.edit_role')}}</h3>

              </div>

              <div class="col-md-7 align-self-center">

                     <ol class="breadcrumb">

                            <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">{{trans('lang.dashboard')}}</a></li>

                            <li class="breadcrumb-item"><a href="{{ url('role') }}">{{trans('lang.role_plural')}}</a> </li>

                            <li class="breadcrumb-item active">{{trans('lang.edit_role')}}</li>

                     </ol>

              </div>

       </div>


       <div class="card-body">

              <div id="data-table_processing" class="dataTables_processing panel panel-default" style="display: none;">

                     {{trans('lang.processing')}}
              </div>

              <div class="error_top" style="display:none"></div>

              <div class="success_top" style="display:none"></div>

              <form action="{{route('role.update', $id)}}" method="post" id="roleForm">
                     @csrf



                     <div class="row restaurant_payout_create">


                            <div class="restaurant_payout_create-inner">

                                   <fieldset>



                                          <legend>{{trans('lang.role_details')}}</legend>



                                          <div class="form-group row width-100 d-flex">



                                                 <label class="col-3 control-label">{{trans('lang.name')}}</label>



                                                 <div class="col-6">



                                                        <input type="text" class="form-control" id="name" name="name" value="{{$roles->role_name}}" {{$roles->id == 1 ? 'disabled' : ''}}>



                                                 </div>



                                                 <div class="col-6 text-right">



                                                        <label for="permissions"



                                                               class="form-label">{{trans('lang.assign_permissions')}}</label>



                                                        <div class="text-right">



                                                               <input type="checkbox" name="all_permission" id="all_permission" {{$roles->id == 1 ? 'disabled' : ''}}>



                                                               <label class="control-label" for="all_permission">{{trans('lang.all_permissions')}}</label>



                                                        </div>



                                                 </div>



                                          </div>







                                          <div class="form-group row width-100">







                                                 <div class="role-table width-100">



                                                        <div class="col-12">



                                                               <table class="table table-striped">



                                                                      <thead>



                                                                             <th>Menu</th>



                                                                             <th>Permission</th>



                                                                      </thead>



                                                                      <tbody>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.role_plural')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"  id="role-list" value="roles.list" name="roles[]"  class="permission" {{in_array('roles.list', $permissions) ? "checked" : "" }} {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"  for="role-list">{{trans('lang.list')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="role-save"



                                                                                                  value="roles.create"



                                                                                                  name="roles[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('roles.create', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="role-save">{{trans('lang.create')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="role-store"



                                                                                                  value="roles.store"



                                                                                                  name="roles[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('roles.store', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="role-store">{{trans('lang.store')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="role-edit"



                                                                                                  value="roles.edit"



                                                                                                  name="roles[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('roles.edit', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="role-edit">{{trans('lang.edit')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="role-update"



                                                                                                  value="roles.update"



                                                                                                  name="roles[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('roles.update', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="role-update">{{trans('lang.update')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="role-delete"



                                                                                                  value="roles.delete"



                                                                                                  name="roles[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('roles.delete', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="role-delete">{{trans('lang.delete')}}</label>







                                                                                    </td>



                                                                             </tr>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.admin_plural')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="admin-list"



                                                                                                  value="admin.list"



                                                                                                  name="admins[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('admin.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="admin-list">{{trans('lang.list')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="admin-create"



                                                                                                  value="admin.create"



                                                                                                  name="admins[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('admin.create', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="admin-create">{{trans('lang.create')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="admin-store"



                                                                                                  value="admin.store"



                                                                                                  name="admins[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('admin.store', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="admin-store">{{trans('lang.store')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="admin-edit"



                                                                                                  value="admin.edit"



                                                                                                  name="admins[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('admin.edit', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="admin-edit">{{trans('lang.edit')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="admin-update"



                                                                                                  value="admin.update"



                                                                                                  name="admins[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('admin.update', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="admin-update">{{trans('lang.update')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="admin-delete"



                                                                                                  value="admin.delete"



                                                                                                  name="admins[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('admin.delete', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="admin-delete">{{trans('lang.delete')}}</label>







                                                                                    </td>



                                                                             </tr>







                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.user_customer')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="user-list"



                                                                                                  value="user.list"



                                                                                                  name="users[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('user.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="user-list">{{trans('lang.list')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="user-edit"



                                                                                                  value="user.edit"



                                                                                                  name="users[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('user.edit', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="user-edit">{{trans('lang.edit')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="user-view"



                                                                                                  value="user.view"



                                                                                                  name="users[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('user.view', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="user-view">{{trans('lang.view')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="user-delete"



                                                                                                  value="user.delete"



                                                                                                  name="users[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('user.delete', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="user-delete">{{trans('lang.delete')}}</label>







                                                                                    </td>



                                                                             </tr>







                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.approve_user_plural')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="approve-user-list"



                                                                                                  value="approve.user.list"



                                                                                                  name="approve_users[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('approve.user.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class="control-label2"



                                                                                                  for="approve-user-list">{{trans('lang.list')}}</label>



                                                                                    </td>



                                                                             </tr>











                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.pending_user_plural')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="pending-user-list"



                                                                                                  value="pending.user.list"



                                                                                                  name="pending_users[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('pending.user.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="pending-user-list">{{trans('lang.list')}}</label>







                                                                                    </td>



                                                                             </tr>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.document_plural')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="documents-list"



                                                                                                  value="document.list"



                                                                                                  name="documents[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('document.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="documents-list">{{trans('lang.list')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="documents-create"



                                                                                                  value="document.create"



                                                                                                  name="documents[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('document.create', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="documents-create">{{trans('lang.create')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="documents-edit"



                                                                                                  value="document.edit"



                                                                                                  name="documents[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('document.edit', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="documents-edit">{{trans('lang.edit')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="documents-delete"



                                                                                                  value="document.delete"



                                                                                                  name="documents[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('document.delete', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="documents-delete">{{trans('lang.delete')}}</label>







                                                                                    </td>



                                                                             </tr>

                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.user_document_plural')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="user-documents-list"



                                                                                                  value="user.document.list"



                                                                                                  name="user-documents[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('user.document.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="user-documents-list">{{trans('lang.list')}}</label>









                                                                                           <input type="checkbox"



                                                                                                  id="user-documents-edit"



                                                                                                  value="user.document.edit"



                                                                                                  name="user-documents[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('user.document.edit', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="user-documents-edit">{{trans('lang.edit')}}</label>





                                                                                    </td>   



                                                                             </tr>







                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.report_plural')}}</strong>







                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="user-report"



                                                                                                  value="user.report"



                                                                                                  name="reports[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('user.report', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class="control-label2"



                                                                                                  for="user-report">{{trans('lang.user')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="ride-report"



                                                                                                  value="ride.report"



                                                                                                  name="reports[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('ride.report', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class="control-label2"



                                                                                                  for="ride-report">{{trans('lang.ride')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="transaction-report"



                                                                                                  value="transaction.report"



                                                                                                  name="reports[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('transaction.report', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class="control-label2"



                                                                                                  for="transaction-report">{{trans('lang.transaction')}}</label>







                                                                                    </td>



                                                                             </tr>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.vehicle_type')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="vehicle-type-list"



                                                                                                  value="vehicle.type.list"



                                                                                                  name="vehicle-type[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('vehicle.type.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="vehicle-type-list">{{trans('lang.list')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="vehicle-type-create"



                                                                                                  value="vehicle.type.create"



                                                                                                  name="vehicle-type[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('vehicle.type.create', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="vehicle-type-create">{{trans('lang.create')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="vehicle-type-edit"



                                                                                                  value="vehicle.type.edit"



                                                                                                  name="vehicle-type[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('vehicle.type.edit', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="vehicle-type-edit">{{trans('lang.edit')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="vehicle-type-delete"



                                                                                                  value="vehicle.type.delete"



                                                                                                  name="vehicle-type[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('vehicle.type.delete', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="vehicle-type-delete">{{trans('lang.delete')}}</label>



                                                                                    </td>



                                                                             </tr>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.vehicle_brand')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="vehicle-brand-list"



                                                                                                  value="vehicle.brand.list"



                                                                                                  name="vehicle-brand[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('vehicle.brand.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="vehicle-brand-list">{{trans('lang.list')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="vehicle-brand-create"



                                                                                                  value="vehicle.brand.create"



                                                                                                  name="vehicle-brand[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('vehicle.brand.create', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="vehicle-brand-create">{{trans('lang.create')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="vehicle-brand-edit"



                                                                                                  value="vehicle.brand.edit"



                                                                                                  name="vehicle-brand[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('vehicle.brand.edit', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="vehicle-brand-edit">{{trans('lang.edit')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="vehicle-brand-delete"



                                                                                                  value="vehicle.brand.delete"



                                                                                                  name="vehicle-brand[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('vehicle.brand.delete', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="vehicle-brand-delete">{{trans('lang.delete')}}</label>



                                                                                    </td>



                                                                             </tr>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.vehicle_model')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="vehicle-model-list"



                                                                                                  value="vehicle.model.list"



                                                                                                  name="vehicle-model[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('vehicle.model.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="vehicle-model-list">{{trans('lang.list')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="vehicle-model-create"



                                                                                                  value="vehicle.model.create"



                                                                                                  name="vehicle-model[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('vehicle.model.create', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="vehicle-model-create">{{trans('lang.create')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="vehicle-model-edit"



                                                                                                  value="vehicle.model.edit"



                                                                                                  name="vehicle-model[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('vehicle.model.edit', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="vehicle-model-edit">{{trans('lang.edit')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="vehicle-model-delete"



                                                                                                  value="vehicle.model.delete"



                                                                                                  name="vehicle-model[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('vehicle.model.delete', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="vehicle-model-delete">{{trans('lang.delete')}}</label>



                                                                                    </td>



                                                                             </tr>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.ride_order_plural')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="ride-order-list"



                                                                                                  value="order.list"



                                                                                                  name="ride_order[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('order.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="ride-order-list">{{trans('lang.list')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="ride-order-delete"



                                                                                                  value="order.delete"



                                                                                                  name="ride_order[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('order.delete', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="ride-order-delete">{{trans('lang.delete')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="ride-order-view"



                                                                                                  value="order.view"



                                                                                                  name="ride_order[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('order.view', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="ride-order-view">{{trans('lang.view')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="user-ride-detail"



                                                                                                  value="user.ride.detail"



                                                                                                  name="user-ride-detail[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('user.ride.detail', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="user-ride-detail">{{trans('lang.booked_user_detail')}}</label>







                                                                                    </td>



                                                                             </tr>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.cms_plural')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="cms"



                                                                                                  value="cms.list"



                                                                                                  name="cms[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('cms.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="cms">{{trans('lang.list')}}</label>



                                                                                           <input type="checkbox"



                                                                                                  id="cms-create"



                                                                                                  value="cms.create"



                                                                                                  name="cms[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('cms.create', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="cms-create">{{trans('lang.create')}}</label>



                                                                                           <input type="checkbox"



                                                                                                  id="cms-edit"



                                                                                                  value="cms.edit"



                                                                                                  name="cms[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('cms.edit', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="cms-edit">{{trans('lang.edit')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="cms-delete"



                                                                                                  value="cms.delete"



                                                                                                  name="cms[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('cms.delete', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="cms-delete">{{trans('lang.delete')}}</label>



                                                                                    </td>



                                                                             </tr>







                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.on_board_plural')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="on-board-list"



                                                                                                  value="onboard.list"



                                                                                                  name="on-board[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('onboard.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="on-board-list">{{trans('lang.list')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="on-board-edit"



                                                                                                  value="onboard.edit"



                                                                                                  name="on-board[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('onboard.edit', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="on-board-edit">{{trans('lang.edit')}}</label>







                                                                                    </td>



                                                                             </tr>







                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.faq_plural')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="faq-list"



                                                                                                  value="faq.list"



                                                                                                  name="faq[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('faq.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="faq-list">{{trans('lang.list')}}</label>



                                                                                           <input type="checkbox"



                                                                                                  id="faq-create"



                                                                                                  value="faq.create"



                                                                                                  name="faq[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('faq.create', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="faq-create">{{trans('lang.create')}}</label>



                                                                                           <input type="checkbox"



                                                                                                  id="faq-edit"



                                                                                                  value="faq.edit"



                                                                                                  name="faq[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('faq.edit', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="faq-edit">{{trans('lang.edit')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="faq-delete"



                                                                                                  value="faq.delete"



                                                                                                  name="faq[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('faq.delete', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="faq-delete">{{trans('lang.delete')}}</label>



                                                                                    </td>



                                                                             </tr>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.complaints')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="complaints-list"



                                                                                                  value="complaints.list"



                                                                                                  name="complaints[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('complaints.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="complaints-list">{{trans('lang.list')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="complaints-edit"



                                                                                                  value="complaints.edit"



                                                                                                  name="complaints[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('complaints.edit', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="complaints-edit">{{trans('lang.edit')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="complaints-delete"



                                                                                                  value="complaints.delete"



                                                                                                  name="complaints[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('complaints.delete', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="complaints-delete">{{trans('lang.delete')}}</label>



                                                                                    </td>



                                                                             </tr>
                                                                              <tr>
                                                                                    <td>
                                                                                           <strong>{{ trans('lang.sos') }}</strong>
                                                                                    </td>
                                                                                    <td>
                                                                                           <input type="checkbox" id="sos-list" value="sos.list" name="sos[]" class="permission" {{ in_array('sos.list', $permissions) ? 'checked' : '' }} {{ $roles->id == 1 ? 'disabled' : '' }}>
                                                                                           <label class=" control-label2" for="sos-list">{{ trans('lang.list') }}</label>

                                                                                           <input type="checkbox" id="sos-edit" value="sos.edit" name="sos[]" class="permission" {{ in_array('sos.edit', $permissions) ? 'checked' : '' }} {{ $roles->id == 1 ? 'disabled' : '' }}>
                                                                                           <label class=" control-label2" for="sos-edit">{{ trans('lang.edit') }}</label>

                                                                                           <input type="checkbox" id="sos-delete" value="sos.delete" name="sos[]" class="permission" {{ in_array('sos.delete', $permissions) ? 'checked' : '' }} {{ $roles->id == 1 ? 'disabled' : '' }}>
                                                                                           <label class=" control-label2" for="sos-delete">{{ trans('lang.delete') }}</label>

                                                                                    </td>
                                                                             </tr>
                                                                             
                                                                             <tr>
                                                                                    <td>
                                                                                           <strong>{{ trans('lang.help_support') }}</strong>
                                                                                    </td>
                                                                                    <td>
                                                                                           <input type="checkbox" id="support-list" value="supportHistory.list" name="supportHistory[]" class="permission" {{ in_array('supportHistory.list', $permissions) ? 'checked' : '' }} {{ $roles->id == 1 ? 'disabled' : '' }}>
                                                                                           <label class=" control-label2" for="support-list">{{ trans('lang.list') }}</label>
                                                                                    </td>
                                                                             </tr>


                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.tax_plural')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="tax-list"



                                                                                                  value="tax.list"



                                                                                                  name="tax[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('tax.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="tax-list">{{trans('lang.list')}}</label>



                                                                                           <input type="checkbox"



                                                                                                  id="tax-create"



                                                                                                  value="tax.create"



                                                                                                  name="tax[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('tax.create', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="tax-create">{{trans('lang.create')}}</label>



                                                                                           <input type="checkbox"



                                                                                                  id="tax-edit"



                                                                                                  value="tax.edit"



                                                                                                  name="tax[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('tax.edit', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="tax-edit">{{trans('lang.edit')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="tax-delete"



                                                                                                  value="tax.delete"



                                                                                                  name="tax[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('tax.delete', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="tax-delete">{{trans('lang.delete')}}</label>



                                                                                    </td>



                                                                             </tr>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.currencies')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="currency-list"



                                                                                                  value="currency.list"



                                                                                                  name="currency[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('currency.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="currency-list">{{trans('lang.list')}}</label>



                                                                                           <input type="checkbox"



                                                                                                  id="currency-create"



                                                                                                  value="currency.create"



                                                                                                  name="currency[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('currency.create', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="currency-create">{{trans('lang.create')}}</label>



                                                                                           <input type="checkbox"



                                                                                                  id="currency-edit"



                                                                                                  value="currency.edit"



                                                                                                  name="currency[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('currency.edit', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="currency-edit">{{trans('lang.edit')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="currency-delete"



                                                                                                  value="currency.delete"



                                                                                                  name="currency[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('currency.delete', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="currency-delete">{{trans('lang.delete')}}</label>



                                                                                    </td>



                                                                             </tr>







                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.all_languages')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="language-list"



                                                                                                  value="language.list"



                                                                                                  name="language[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('language.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="language-list">{{trans('lang.list')}}</label>



                                                                                           <input type="checkbox"



                                                                                                  id="language-create"



                                                                                                  value="language.create"



                                                                                                  name="language[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('language.create', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="language-create">{{trans('lang.create')}}</label>



                                                                                           <input type="checkbox"



                                                                                                  id="language-edit"



                                                                                                  value="language.edit"



                                                                                                  name="language[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('language.edit', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="language-edit">{{trans('lang.edit')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="language-delete"



                                                                                                  value="language.delete"



                                                                                                  name="language[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('language.delete', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="language-delete">{{trans('lang.delete')}}</label>



                                                                                    </td>



                                                                             </tr>







                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.complaint_subject')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="complaint-subject-list"



                                                                                                  value="complaint.subject.list"



                                                                                                  name="complaint-subject[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('complaint.subject.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="complaint-subject-list">{{trans('lang.list')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="complaint-subject-create"



                                                                                                  value="complaint.subject.create"



                                                                                                  name="complaint-subject[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('complaint.subject.create', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="complaint-subject-create">{{trans('lang.create')}}</label>



                                                                                           <input type="checkbox"



                                                                                                  id="complaint-subject-edit"



                                                                                                  value="complaint.subject.edit"



                                                                                                  name="complaint-subject[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('complaint.subject.edit', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="complaint-subject-edit">{{trans('lang.edit')}}</label>



                                                                                           <input type="checkbox"



                                                                                                  id="complaint-subject-delete"



                                                                                                  value="complaint.subject.delete"



                                                                                                  name="complaint-subject[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('complaint.subject.delete', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="complaint-subject-delete">{{trans('lang.delete')}}</label>



                                                                                    </td>



                                                                             </tr>







                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.dynamic_notification')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="dynamic-notification-list"



                                                                                                  value="dynamic.notification.list"



                                                                                                  name="dynamic-notification[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('dynamic.notification.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="dynamic-notification-list">{{trans('lang.list')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="dynamic-notification-edit"



                                                                                                  value="dynamic.notification.edit"



                                                                                                  name="dynamic-notification[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('dynamic.notification.edit', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="dynamic-notification-edit">{{trans('lang.edit')}}</label>











                                                                                    </td>



                                                                             </tr>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.email_templates')}}</strong>



                                                                                    </td>







                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="email-template-list"



                                                                                                  value="email.template.index"



                                                                                                  name="email-template[]"



                                                                                                  class="permission"  {{in_array('email.template.index', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="email-template-list">{{trans('lang.list')}}</label>







                                                                                           <input type="checkbox"



                                                                                                  id="email-template-edit"



                                                                                                  value="email.template.save"



                                                                                                  name="email-template[]"



                                                                                                  class="permission" {{in_array('email.template.save', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="email-template-edit">{{trans('lang.edit')}}</label>







                                                                                    </td>



                                                                             </tr>











                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.payout_request')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="payout-request-list"



                                                                                                  value="payout-request"



                                                                                                  name="payout-request[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('payout-request', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="payout-request-list">{{trans('lang.list')}}</label>







                                                                                    </td>



                                                                             </tr>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.users_wallet_transactions')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="users-wallet-transactions"



                                                                                                  value="user.wallet.list"



                                                                                                  name="users-wallet-transaction[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('user.wallet.list', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="users-wallet-transactions">{{trans('lang.list')}}</label>







                                                                                    </td>



                                                                             </tr>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.app_setting_globals')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="global-setting"



                                                                                                  value="global-setting"



                                                                                                  name="global-setting[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('global-setting', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="global-setting">{{trans('lang.update')}}</label>







                                                                                    </td>



                                                                             </tr>
                                                                              <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.app_setting_maintenance')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="maintenance-setting"



                                                                                                  value="maintenance-setting"


                                                                                                  name="maintenance-setting[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('maintenance-setting', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="maintenance-setting">{{trans('lang.update')}}</label>







                                                                                    </td>



                                                                             </tr>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.app_setting_adv_banners')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="advertise-setting"



                                                                                                  value="advertise-setting"



                                                                                                  name="advertise-setting[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('advertise-setting', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="advertise-setting">{{trans('lang.update')}}</label>



                                                                                    </td>



                                                                             </tr>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.admin_commission')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="admin-commission"



                                                                                                  value="admin-commision"



                                                                                                  name="admin-commission[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('admin-commision', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="admin-commission">{{trans('lang.update')}}</label>







                                                                                    </td>



                                                                             </tr>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.notification_settings')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="notification-setting"



                                                                                                  value="notification-setting"



                                                                                                  name="notification-setting[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('notification-setting', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="notification-setting">{{trans('lang.update')}}</label>







                                                                                    </td>



                                                                             </tr>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.payment_methods')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="payment-method-list"



                                                                                                  value="payment-method"



                                                                                                  name="payment-method[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('payment-method', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="payment-method-list">{{trans('lang.update')}}</label>



                                                                                    </td>



                                                                             </tr>







                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.homepageTemplate')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="homepageTemplate"



                                                                                                  value="home-page"



                                                                                                  name="homepageTemplate[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('home-page', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="homepageTemplate">{{trans('lang.update')}}</label>







                                                                                    </td>



                                                                             </tr>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.header_template')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="header-template"



                                                                                                  value="header"



                                                                                                  name="header-template[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('header', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="header-template">{{trans('lang.update')}}</label>







                                                                                    </td>



                                                                             </tr>







                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.footer_template')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="footer-template"



                                                                                                  value="footer"



                                                                                                  name="footer-template[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('footer', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="footer-template">{{trans('lang.update')}}</label>







                                                                                    </td>



                                                                             </tr>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.privacy_policy')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="privacy"



                                                                                                  value="privacy"



                                                                                                  name="privacy[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('privacy', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="privacy">{{trans('lang.update')}}</label>



                                                                                    </td>



                                                                             </tr>



                                                                             <tr>



                                                                                    <td>



                                                                                           <strong>{{trans('lang.terms_and_conditions')}}</strong>



                                                                                    </td>



                                                                                    <td>



                                                                                           <input type="checkbox"



                                                                                                  id="terms"



                                                                                                  value="terms"



                                                                                                  name="terms[]"



                                                                                                  class="permission"



                                                                                                  {{in_array('terms', $permissions) ? "checked" : "" }}



                                                                                                  {{$roles->id == 1 ? 'disabled' : ''}}>



                                                                                           <label class=" control-label2"



                                                                                                  for="terms">{{trans('lang.update')}}</label>



                                                                                    </td>



                                                                             </tr>







                                                                      </tbody>



                                                               </table>



                                                        </div>



                                                 </div>







                                          </div>







                                   </fieldset>



                            </div>







                     </div>







                     <div class="form-group col-12 text-center btm-btn">



                            @if($roles->id != 1)



                                   <button type="button" class="btn btn-primary edit-form-btn"><i class="fa fa-save"></i> {{trans('lang.save')}} </button>



                            @endif







                            <a href="{{url('role')}}" class="btn btn-default"><i class="fa fa-undo"></i>{{trans('lang.cancel')}}</a>



                     </div>



              </form>







       </div>



</div>



@endsection







@section('scripts')







<script>



       $(".edit-form-btn").click(async function () {







              $(".success_top").hide();



              $(".error_top").hide();



              var name = $("#name").val();







              if (name == "") {



                     $(".error_top").show();



                     $(".error_top").html("");



                     $(".error_top").append("<p>{{trans('lang.user_name_help')}}</p>");



                     window.scrollTo(0, 0);



                     return false;



              } else {



                     $('form#roleForm').submit();







              }







       });







       $('#all_permission').on('click', function () {







              if ($(this).is(':checked')) {



                     $.each($('.permission'), function () {



                            $(this).prop('checked', true);



                     });



              } else {



                     $.each($('.permission'), function () {



                            $(this).prop('checked', false);



                     });



              }







       });



</script>







@endsection



