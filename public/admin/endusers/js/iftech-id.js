function set_timer(timer) {
    document.getElementById("time_countdown").innerHTML = "";
    $("#li_ses_timer").show();
    $("#li_sign_out").hide();

    var countDownDate = new Date(timer).getTime();

    var x = setInterval(function () {	
	const tanggal = new Date();
	const options = {
  		timeZone: 'Asia/Jakarta', // Asia/Jakarta corresponds to UTC +7 (WIB)
 year: 'numeric',
  month: '2-digit',
  day: '2-digit',
  hour: '2-digit',
  minute: '2-digit',
  second: '2-digit',
  hour12: false
		};

	const wibTime = new Intl.DateTimeFormat('en-US', options).format(tanggal);
	var obj = new Date(wibTime);
	var nows = obj.getTime();

	var now = new Date().getTime();
	//console.log("Date in WIB :", nows); 
        var distance = countDownDate - nows;
        var minutes = Math.floor(
            (distance % (1000 * 60 * 60 * 24)) / (1000 * 60)
        );
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById("time_countdown").innerHTML =
            minutes + "m " + seconds + "s ";
        // document.getElementById("time_countdown").innerHTML = timer;
        if (distance < 0) {
            clearInterval(x);
            // document.getElementById("time_countdown").innerHTML = "EXPIRED";
            $("#li_ses_timer").hide();
            $("#li_sign_out").show();
            document.getElementById("FrmSoal").submit();
        }
    }, 1000);
}

function ses_timer_ist_9(timer) {
    document.getElementById("time_countdown_ses_timer_ist_9").innerHTML = "";

    var countDownDate = new Date(timer).getTime();

    var x = setInterval(function () {
const tanggal = new Date();
	const options = {
  		timeZone: 'Asia/Jakarta', // Asia/Jakarta corresponds to UTC +7 (WIB)
 year: 'numeric',
  month: '2-digit',
  day: '2-digit',
  hour: '2-digit',
  minute: '2-digit',
  second: '2-digit',
  hour12: false
		};

	const wibTime = new Intl.DateTimeFormat('en-US', options).format(tanggal);
	var obj = new Date(wibTime);
	var nows = obj.getTime();

        var now = new Date().getTime();
        var distance = countDownDate - nows;
        var minutes = Math.floor(
            (distance % (1000 * 60 * 60 * 24)) / (1000 * 60)
        );
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

        document.getElementById("time_countdown_ses_timer_ist_9").innerHTML =
            minutes + "m " + seconds + "s ";
        if (distance < 0) {
            $("#ts_body").show();
            $("#mdl_timer_ist_9").modal("hide");
            clearInterval(x);
            document.getElementById(
                "time_countdown_ses_timer_ist_9"
            ).innerHTML = "EXPIRED";
            $("#mdl_timer_ist_9_body").html("EXPIRED");
        }
    }, 1000);
}

function hanyanumerik(id, value) {
    if (/([^-.0123456789]|)/g.test(value)) {
        $("#" + id).val(value.replace(/([^-.0123456789])/g, ""));
    }
}
function copyvalues(target, value) {
    if (/([^-.0123456789]|)/g.test(value)) {
        $("#" + target).val(value.replace(/([^-.0123456789])/g, ""));
    }
}

function reChange(jab, seq, val) {
    alert(jab + "/" + seq + "/" + val);
    $("#jawaban2_" + seq).append("<option>BMW</option>");
    // $('#jawaban2_1').empty().append('<option selected="selected" value="test">White</option>');
}
