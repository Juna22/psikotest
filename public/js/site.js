$.ajaxSetup({
  headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  }
});

function loadItems(element, path, selectInputClass) {
  var selectedVal = $(element).val();
  // select all
  if (selectedVal == -1) {
    return;
  }
  $.ajax({
  type: 'GET',
  url: path + selectedVal,
  success: function (datas) {
    if (!datas || datas.length === 0) {
       return;
    }
    for (var  i = 0; i < datas.length; i++) {
      $(".js-empcode").empty().append($('<input class="form-control col-md-7 col-xs-12" value="'+datas[i].emp_code+'" name="emp_code" type="text" readonly="true" id="emp_code">'));
      $(".js-department").empty().append($('<input class="form-control col-md-7" value="'+datas[i].department+'" col-xs-12" name="department" type="text" readonly="true" id="department">'));
      $(".js-department_code").empty().append($('<input class="form-control col-md-7" value="'+datas[i].department_code+'" col-xs-12" name="department_sebelum_code" type="hidden" readonly="true" id="department_code">'));
      $(".js-division_code").empty().append($('<input class="form-control col-md-7" value="'+datas[i].division_code+'" col-xs-12" name="division_sebelum_code" type="hidden" readonly="true" id="division_code">'));      
      $(".js-division").empty().append($('<input class="form-control col-md-7" value="'+datas[i].division+'" col-xs-12" name="division" type="text" readonly="true" id="division">'));
      $(".js-jabatan").empty().append($('<input class="form-control col-md-7 col-xs-12" value="'+datas[i].grade_cat_name+'" name="jabatan" type="text" readonly="true" id="jabatan">'));
      $(".js-jabatan_code").empty().append($('<input class="form-control col-md-7 col-xs-12" value="'+datas[i].grade_cat_code+'" name="jabatan_kode" type="hidden" readonly="true" id="jabatan_kode">'));
      $(".js-joindate").empty().append($('<input class="form-control col-md-7 col-xs-12" value="'+datas[i].join_date+'" name="joindate" type="text" readonly="true" id="joindate">'));
      $(".js-masakerja").empty().append($('<input class="form-control col-md-7 col-xs-12" value="'+datas[i].umur+' tahun" name="masakerja" type="text" readonly="true" id="masakerja">'));
      $(".js-status").empty().append($('<input class="form-control col-md-7 col-xs-12" value="'+datas[i].emp_status+'" name="statusemp" type="text" readonly="true" id="status">'));
      $(".js-statuscode").empty().append($('<input class="form-control col-md-7 col-xs-12" value="'+datas[i].emp_status_code+'" name="statuscode" type="hidden" readonly="true" id="status_code">'));
      $(".js-email").empty().append($('<input class="form-control col-md-7 col-xs-12" value="'+datas[i].email+'" name="email" type="text" readonly="true" id="email">'));
      $(".js-plant_code").empty().append($('<input class="form-control col-md-7 col-xs-12" value="'+datas[i].plant_code+'" name="plant_code" type="text" readonly="true" id="plant_code">'));
    }
  },
  error: function (ex) {
  }
  });
}

function loadEmployee(element) {
  /*$('.js-empcode').empty().append('<input id="emp_code" class="form-control col-md-7 col-xs-12" name="emp_code" type="text" readonly="true">');
  $('.js-department').empty().append('<input id="department" class="form-control col-md-7 col-xs-12" name="department" type="text" readonly="true">');
  $('.js-department_code').empty().append('<input id="department" class="form-control col-md-7 col-xs-12" name="department_sebelum_code" type="hidden" readonly="true">');
  $('.js-division_code').empty().append('<input id="division_sebelum_code" class="form-control col-md-7 col-xs-12" name="division_sebelum_code" type="hidden" readonly="true">');
  $('.js-jabatan').empty().append('<input id="jabatan" class="form-control col-md-7 col-xs-12" name="jabatan" type="text" readonly="true">');
  $('.js-division').empty().append('<input id="division" class="form-control col-md-7 col-xs-12" name="division" type="text" readonly="true">');
  $('.js-jabatan_code').empty().append('<input id="jabatan" class="form-control col-md-7 col-xs-12" name="jabatan_sebelum" type="hidden" readonly="true">');
  $('.js-joindate').empty().append('<input id="joindate" class="form-control col-md-7 col-xs-12" name="joindate" type="text" readonly="true">');
  $('.js-masakerja').empty().append('<input id="masakerja" class="form-control col-md-7 col-xs-12" name="masakerja" type="text" readonly="true">');
  $('.js-status').empty().append('<input id="masakerja" class="form-control col-md-7 col-xs-12" name="statusemp" type="text" readonly="true">');
  $('.js-statuscode').empty().append('<input id="statuscode" class="form-control col-md-7 col-xs-12" name="statuscode" type="text" readonly="true">');
  $('.js-email').empty().append('<input id="email" class="form-control col-md-7 col-xs-12" name="email" type="text" readonly="true">');*/
  loadItems(element, '../api/employee/', '.js-empcode');
}

function loadEmployeeEdit(element) {
  $('.js-empcode').empty().append('<input id="emp_code" class="form-control col-md-7 col-xs-12" name="emp_code" type="text" readonly="true" " name="emp_code" type="text" readonly="true" id="emp_code">');
  $('.js-department').empty().append('<input id="department" class="form-control col-md-7 col-xs-12" name="department" type="text" readonly="true" " col-xs-12" name="department" type="text" readonly="true" id="department">');
  $('.js-department_code').empty().append('<input id="department_sebelum_code" class="form-control col-md-7 col-xs-12" name="department_sebelum_code" type="hidden" readonly="true" " col-xs-12" name="department_sebelum_code" type="hidden" readonly="true" id="department_code">');
  $('.js-division_code').empty().append('<input id="division_sebelum_code" class="form-control col-md-7 col-xs-12" name="division_sebelum_code" type="hidden" readonly="true" " col-xs-12" name="division_sebelum_code" type="hidden" readonly="true" id="division_code">');
  $('.js-jabatan').empty().append('<input id="jabatan" class="form-control col-md-7 col-xs-12" name="jabatan" type="text" readonly="true" " col-xs-12" name="division" type="text" readonly="true" id="division">');
  $('.js-division').empty().append('<input id="division" class="form-control col-md-7 col-xs-12" name="division" type="text" readonly="true" " name="jabatan" type="text" readonly="true" id="jabatan">');
  $('.js-jabatan_code').empty().append('<input id="jabatan_kode" class="form-control col-md-7 col-xs-12" name="jabatan_kode" type="hidden" readonly="true" " name="jabatan_kode" type="hidden" readonly="true" id="jabatan_kode">');
  $('.js-joindate').empty().append('<input id="joindate" class="form-control col-md-7 col-xs-12" name="joindate" type="text" readonly="true" " name="joindate" type="text" readonly="true" id="joindate">');
  $('.js-masakerja').empty().append('<input id="masakerja" class="form-control col-md-7 col-xs-12" name="masakerja" type="text" readonly="true"  tahun" name="masakerja" type="text" readonly="true" id="masakerja">');
  $('.js-status').empty().append('<input id="masakerja" class="form-control col-md-7 col-xs-12" name="statusemp" type="text" readonly="true" " name="statusemp" type="text" readonly="true" id="status">');
  $('.js-statuscode').empty().append('<input id="statuscode" class="form-control col-md-7 col-xs-12" name="statuscode" type="text" readonly="true" " name="statuscode" type="hidden" readonly="true" id="status_code">');
  $('.js-email').empty().append('<input id="email" class="form-control col-md-7 col-xs-12" name="email" type="text" readonly="true" " name="email" type="text" readonly="true" id="email">');
  $(".js-plant_code").empty().append($('<input class="form-control col-md-7 col-xs-12" value="'+datas[i].plant_code+'" name="plant_code" type="text" readonly="true" id="plant_code">'));
  loadItems(element, '../../api/employee/', '.js-empcode');
}

function registerEvents() {
  $('.js-employee').change(function() {
    loadEmployee(this);
  });

  $('.js-employee-edit').change(function() {
    loadEmployeeEdit(this);
  });  
}

function init() {
  registerEvents();
}

init();