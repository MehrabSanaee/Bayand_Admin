@extends('dashboard::layouts.master')
@section('title' , 'دسته بندی فروشگاه ها')
@section('breadcrumb')
   <div class="page-header">
      <div class="page-block">
         <div class="row align-items-center">
            <div class="col-md-12">
               <ul class="breadcrumb">
                  <li class="breadcrumb-item"><a href="/">خانه</a></li>
                  <li class="breadcrumb-item"><a href="javascript: void(0)">فروشگاه ها</a></li>
                  <li class="breadcrumb-item" aria-current="page">دسته بندی فروشگاه ها</li>
               </ul>
            </div>
            <div class="col-md-12">
               <div class="page-header-title"><h2 class="mb-0">دسته بندی فروشگاه ها</h2></div>
                <a href="#"
                   style="float: left;"
                   class="btn btn-primary d-inline-flex align-items-center gap-2"
                   data-bs-toggle="modal"
                   data-bs-target=".add_loan"><i
                        class="ti ti-plus f-18"></i> افزودن دسته بندی</a>
            </div>
            @if(session()->has('success'))
            <div class="toast text-white bg-success fade show" style="position: absolute; left: 45px;" role="alert" aria-live="assertive" aria-atomic="true">
               <div class="d-flex">
                  <div class="toast-body"> {{ session('success') }}</div>
                  <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
               </div>
            </div>
            @endif
         </div>
      </div>
   </div>
@endsection

@section('content')
   <div class="col-12">
      <div class="card">
         <div class="card-body">
            <ul class="nav nav-tabs invoice-tab border-bottom mb-0" id="myTab" role="tablist">
               <li class="nav-item" role="presentation">
                  <button class="nav-link active" id="analytics-tab-1" data-bs-toggle="tab"
                          data-bs-target="#analytics-tab-1-pane" type="button" role="tab"
                          aria-controls="analytics-tab-1-pane" aria-selected="true">
                            <span class="d-flex align-items-center gap-2">همه دسته بندی ها
                                <span class="avtar rounded-circle bg-light-primary">{{count($categories)}}</span>
                            </span>
                  </button>
               </li>
               <input type="text" id="searchInput" style="width: auto; position: absolute; left: 25px;" class="form-control" placeholder="جستجوی دسته بندی ها...">

            </ul>
            <div class="tab-content" id="myTabContent">
               <div class="tab-pane fade show active" id="analytics-tab-1-pane" role="tabpanel"
                    aria-labelledby="analytics-tab-1" tabindex="0">
                  <div class="table-responsive">
                     <table class="table table-hover" id="pc-dt-simple-1">
                        <thead>
                        <tr>
                           <th class="text-center">نام دسته بندی</th>
                           <th class="text-center">وضعیت</th>
                           <th class="text-center">تصویر</th>
                           <th class="text-end">عملیات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($categories as $cat)
                           <tr>
                              <td class="text-center">{{$cat->name}}</td>
                               <td class="text-center">
                                   @if($cat->status === 1)
                                   <span class="badge bg-light-success">فعال</span>
                                       @else
                                       <span class="badge bg-light-danger">غیر فعال</span>

                                   @endif
                              </td>

                               <td class="text-center"> <img src="https://admin.bayand.ir/{{$cat->pic}}"> </td>
                               <td class="text-end">
                                   <ul class="list-inline mb-0">
                                       <li class="list-inline-item">
                                           <a href="#"
                                              class="avtar avtar-s btn-link-warning btn-pc-default edit-btn"
                                              data-bs-toggle="modal"
                                              data-bs-target="#edit_category"
                                              data-id="{{ $cat->id }}">
                                               <i class="ti ti-pencil f-20"></i>
                                           </a>
                                       </li>
                                       <li class="list-inline-item">
                                           <a href="#"
                                              class="avtar avtar-s btn-link-danger btn-pc-default delete-btn"
                                              data-bs-toggle="modal"
                                              data-bs-target="#deleteModal"
                                              data-id="{{ $cat->id }}">
                                               <i class="ti ti-trash f-20"></i>
                                           </a>
                                       </li>
                                   </ul>
                               </td>
                           </tr>
                        @endforeach
                        </tbody>
                     </table>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!--Add category Modal -->
   <div class="modal fade add_loan" id="add_loan" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
       <div class="modal-dialog modal-xl">
           <div class="modal-content">
               <div class="modal-header">
                   <h5 class="modal-title h4" id="myLargeModalLabel">افزودن دسته بندی جدید</h5>
                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <form enctype="multipart/form-data" class="needs-validation" novalidate="" action="category/create" method="POST">
                   @csrf
                   <div class="modal-body">
                       <div class="row">
                           <div class="col-md-4 mb-3">
                               <label class="form-label" for="loanName">نام دسته بندی</label>
                               <input type="text" class="form-control" name="name" id="loanName" placeholder="گردشگری" required>
                               <div class="invalid-feedback">وارد کردن نام دسته بندی ضروری می باشد</div>
                           </div>
                           <div class="col-md-4 mb-3">
                               <label class="form-label" for="loanType">وضعیت</label>
                               <select id="loanType" name="status" class="form-select">
                                   <option value="1" selected="selected">فعال</option>
                                   <option value="0">غیر فعال</option>
                               </select>
                           </div>
                           <div class="col-md-4 mb-3">
                               <label class="form-label" for="loanLogo">تصویر دسته بندی</label>
                               <div class="input-group">
                                   <input type="file" id="loanLogo" name="logo" placeholder="فایل تصویر " class="form-control" aria-label="file example" required>
                               </div>
                           </div>
                       </div>


                   </div>
                   <div class="modal-footer">
                       <button type="submit" class="btn btn-success">
                           ذخیره
                       </button>
                       <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                           خروج
                       </button>
                   </div>
               </form>
           </div>
       </div>
   </div>

   <!-- Edit category Modal -->
   <div class="modal fade" id="edit_category" tabindex="-1" role="dialog" aria-labelledby="editCategoryLabel" aria-hidden="true">
       <div class="modal-dialog modal-xl">
           <div class="modal-content">
               <div class="modal-header">
                   <h5 class="modal-title h4" id="editCategoryLabel">ویرایش دسته بندی</h5>
                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <form enctype="multipart/form-data" id="editCategoryForm" method="POST">
                   @csrf
                   @method('PUT')
                   <div class="modal-body">
                       <div class="row">
                           <div class="col-md-4 mb-3">
                               <label class="form-label" for="editName">نام دسته بندی</label>
                               <input type="text" class="form-control" name="name" id="editName" required>
                               <div class="invalid-feedback">وارد کردن نام دسته بندی ضروری می باشد</div>
                           </div>
                           <div class="col-md-4 mb-3">
                               <label class="form-label" for="editStatus">وضعیت</label>
                               <select id="editStatus" name="status" class="form-select">
                                   <option value="1">فعال</option>
                                   <option value="0">غیر فعال</option>
                               </select>
                           </div>
                           <div class="col-md-4 mb-3">
                               <label class="form-label" for="editLogo">تصویر دسته بندی</label>
                               <div class="input-group">
                                   <input type="file" id="editLogo" name="logo" class="form-control">
                                   <img id="currentImage" src="" class="mt-2" style="max-width: 100px; display: none;">
                               </div>
                           </div>
                       </div>
                   </div>
                   <div class="modal-footer">
                       <button type="submit" class="btn btn-success">ذخیره تغییرات</button>
                       <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">خروج</button>
                   </div>
               </form>
           </div>
       </div>
   </div>

   <!-- Remove category modal -->
   <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
       <div class="modal-dialog" role="document">
           <div class="modal-content">
               <div class="modal-header">
                   <h5 class="modal-title" id="deleteModalLabel">حذف دسته بندی</h5>
                   <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
               </div>
               <form method="POST" id="deleteForm">
                   @csrf
                   @method('DELETE')
                   <div class="modal-body">
                       <p class="f-16">آیا از حذف دسته بندی مطمئن هستید؟</p>
                       <span class="bg-light-danger">در صورت تایید، اطلاعات حذف شده غیرقابل برگشت می باشد.</span>
                       <input type="hidden" name="category_id" id="category_id">
                   </div>
                   <div class="modal-footer">
                       <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">انصراف</button>
                       <button type="submit" class="btn btn-danger">حذف دسته بندی</button>
                   </div>
               </form>
           </div>
       </div>
   </div>
@endsection

@section('customJS')
    <script>
        $(document).ready(function() {
            // افزودن اعتبارسنجی به فرم
            $('form.needs-validation').on('submit', function(e) {
                e.preventDefault();
                let isValid = true;

                // اعتبارسنجی فیلد نام
                const nameField = $('#loanName');
                if ($.trim(nameField.val()) === '') {
                    isValid = false;
                    nameField.addClass('is-invalid');
                } else {
                    nameField.removeClass('is-invalid');
                }

                // اعتبارسنجی فایل تصویر
                const fileField = $('#loanLogo')[0];
                const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                if (!fileField.files[0]) {
                    isValid = false;
                    $(fileField).addClass('is-invalid');
                } else if (!allowedTypes.includes(fileField.files[0].type)) {
                    isValid = false;
                    $(fileField).addClass('is-invalid');
                    $(fileField).siblings('.invalid-feedback').text('فقط فرمت‌های JPEG، PNG و GIF مجاز هستند');
                } else {
                    $(fileField).removeClass('is-invalid');
                }

                // ارسال فرم در صورت معتبر بودن
                if (isValid) {
                    this.submit();
                }
            });

            // ریست خطاها هنگام تغییر مقادیر
            $('form.needs-validation input, form.needs-validation select').on('input change', function() {
                $(this).removeClass('is-invalid');
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.edit-btn').click(function() {
                const categoryId = $(this).data('id');
                console.log(categoryId);
                const form = $('#editCategoryForm');
                const modalTitle = $('#editCategoryLabel');

                form.attr('action', `category/${categoryId}/update`);

                $.ajax({
                    url: `category/${categoryId}/edit`,
                    method: 'GET',
                    success: function(response) {
                        $('#editName').val(response.name);
                        $('#editStatus').val(response.status);

                        modalTitle.text(`ویرایش دسته بندی: ${response.name}`);
                    },
                    error: function(xhr) {
                        console.error('خطا در دریافت داده:', xhr.responseText);
                    }
                });
            });

            $('#editCategoryForm').on('submit', function(e) {
                e.preventDefault();
                this.submit();
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.delete-btn').click(function() {
                const categoryId = $(this).data('id');
                $('#category_id').val(categoryId);
                $('#deleteForm').attr('action', `category/${categoryId}`);
            });

            $('#deleteForm').submit(function(e) {
                e.preventDefault();

                $.ajax({
                    url: $(this).attr('action'),
                    method: 'DELETE',
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#deleteModal').modal('hide');
                        location.reload(); // Refresh page to update list
                    },
                    error: function(xhr) {
                        console.error('Error:', xhr.responseText);
                    }
                });
            });
        });
    </script>
@endsection
