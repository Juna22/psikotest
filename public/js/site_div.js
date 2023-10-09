function loadItemsDiv(element, path, selectInputClass) {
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
      $(selectInputClass).append($('<option>', {
        value: datas[i].division_code,
        text: datas[i].division
    }));
    
    }
  },
  error: function (ex) {
  }
  });
}

function loadDivision(element) {
  $('.js-division-sel').empty().append('<option value="">Select Division</option>');
  loadItemsDiv(element, '../api/division/', '.js-division-sel');
}

function loadDivisionReport(element) {
  $('.js-division-sel-rep').empty().append('<option value="">Select Division</option>');
  loadItemsDiv(element, 'api/division/', '.js-division-sel-rep');
}

function loadDivisionEdit(element) {
  $('.js-division-sel').empty().append('<option value="">Select Division</option>');
  loadItemsDiv(element, '../../api/division/', '.js-division-sel');
}

function registerEvents() {
  $('.js-dept-sel').change(function() {
    loadDivision(this);
  });

  $('.js-dept-sel-edit').change(function() {
    loadDivisionEdit(this);
  });

  $('.js-dept-sel-rep').change(function() {
    loadDivisionReport(this);
  });    
}

function init() {
  registerEvents();
}

init();