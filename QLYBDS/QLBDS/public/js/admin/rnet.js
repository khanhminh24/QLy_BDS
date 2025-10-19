$(document).ready(function () {
    jQuery.validator.messages.required = "Trường này là bắt buộc, vui lòng nhập dữ liệu!";
    jQuery.validator.messages.number = "Trường nhập không phải là số, vui lòng nhập lại!";
    jQuery.validator.messages.email = "Trường nhập không phải là email, vui lòng nhập lại!";
    jQuery.validator.messages.remote = "Dữ liệu đã tồn tại, vui lòng kiểm tra lại!";
    jQuery.validator.messages.minlength = "Độ dài quá ngắn. Vui lòng nhập lớn hơn 5 ký tự";
    jQuery.validator.messages.maxlength = "Quá dài. Vui lòng biên tập lại.";
    $("#adminForm").validate();
    $('.date').datepicker({
        format: 'dd/mm/yyyy',
        todayBtn: true,
        todayHighlight: true
    });
    $("#UploadImg").change(function () {
        var data = new FormData();
        var files = $("#UploadImg").get(0).files;
        if (files.length > 0) {
            for (i = 0; i < files.length; i++)
                data.append("MyImages" + i, files[i]);
        }
        $.ajax({
            url: "/AjaxData/UploadFile",
            type: "POST",
            processData: false,
            contentType: false,
            data: data,
            success: function (response) {
                $("#showimg").html(response);
            },
            error: function (er) {
                alert(er);
            }
        });
    });
    $(".rns2").select2({ width: 'resolve' });
    $(".rnarea").change(function () {
        var wl = $('#Rd_Lw').val() == "" ? 0 : $('#Rd_Lw').val();
        var hl = $('#Rd_Lh').val() == "" ? 0 : $('#Rd_Lh').val();
        if (parseFloat(wl) > 0 && parseFloat(hl) > 0) {
            $('#Rd_Tta').val((wl * hl).toFixed(2));
        }
    });
    $(".rnct").change(function () {
        var sum = 0;
        $(".rnct").each(function () {
            var val = parseFloat($(this).val());
            if (!isNaN(val)) {
                sum += val;
            }
        });
        $('#Ct_Total').attr('value', sum);
        RNShowMoney('Ct_Total', 'Show_Ct_Total');
    });
    $("#Ct_Total").change(function () {
        var sum = 0;
        $(".rnct").each(function () {
            var val = parseFloat($(this).val());
            if (!isNaN(val)) {
                sum += val;
            }
        });
        var total = $('#Ct_Total').val();
        $('#Ct_Debt').attr('value', total - sum);
        RNShowMoney('Ct_Debt', 'Show_Ct_Debt');
    });
    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });
    $("#menu-toggle").click(function (e) {
        e.preventDefault();
        $("#wrapper").toggleClass("toggled");
        $("#wrapper.toggled").find("#sidebar-wrapper").find(".collapse").collapse("hide");
    });
});
function RNShowMoreInfo(id) {
    var tag = "minfo_" + id;
    $("#" + tag).toggle();
}
function SetPage(page) {
    if (parseInt(page) > 0) {
        $('#ToPage').val(page);
        $("#adminForm").submit();
    }
}
function SetPagesize(txtSize, hdsize) {
    var number = $("#" + txtSize).val();
    if (parseInt(number) > 0) {
        $('#' + hdsize).val(number);
        $("#adminForm").submit();
    }
}
function RNGetDropText(gid, sid) {
    var text = $("#" + gid + " option:selected").text();
    $("#" + sid).val(text);
}
function RNSetDropValue(gid, sid) {
    var value = $("#" + gid).val();
    $("#" + sid).val(value);
}
//Lay gia tri hidden vao trong textbox
function RNSetHiddenValueToText(hid, tid) {
    var a = $("#" + hid).val();
    $("#" + tid).val(a);
}
//Chia gia tri theo thang, co nhan voi x lan
function RNGetDayValue(did, sid, x) {
    var price = $("#" + did).val();
    if (parseFloat(price) > 0)
        if (x <= 0)
            $("#" + sid).val(parseFloat(price));
        else
            $("#" + sid).val(parseFloat(price) * x);
}
function RNResetFilter() {
    $('#adminForm input[type=text], #adminForm select').each(function () {
        $(this).val("");
    });
    if ($("#ToPage").length) $("#ToPage").val("");
    if ($("#hdAction").length) $("#hdAction").val("");
    document.adminForm.submit();
}
function RNSaveAndNext() {
    $("#hdNext").val("next");
    document.adminForm.submit();
}
function RNConfirmAction() {
    if (confirm("Bạn có chắc chắn muốn thực hiện chức năng này?")) {
        return true;
    } else {
        return false;
    }
}
function isInt(n) {
    if (isNaN(n)) {
        return false;
    }
    var reg = new RegExp('^\\d+$');
    return reg.test(n);
}
function formatNumber(num) {
    return num.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1,");
}
function RNShowMoney(valueid, showid) {
    var r = $("#" + valueid).val();
    if (isInt(r)) {
        $("#" + showid).html("(" + formatNumber(parseFloat(r)) + " VNĐ)");
    } else
        $("#" + showid).html("VNĐ");
}
function RNSetYN(id, action, prefix, cvalue) {
    if (confirm("Bạn có muốn thay đổi trạng thái?")) {
        var strImg = "";
        if (cvalue == 1) {
            strImg = "<i class='fa fa-check-square-o' style='cursor:pointer;' onclick= \"RNSetYN(" + id + ",'" + action + "','" + prefix + "',0);\"></i>";
        } else {
            strImg = "<i class='fa fa-times' style='cursor:pointer;' onclick= \"RNSetYN(" + id + ",'" + action + "','" + prefix + "',1);\"></i>";
        }
        $.get('/AjaxData/' + action + '/' + id, function (data) {
            if (data == true) {
                var tag = prefix + "_" + id;
                document.getElementById(tag).innerHTML = "";
                document.getElementById(tag).innerHTML = strImg;
                alert("Thay đổi thành công.");
            } else {
                alert("Thay đổi thất bại.");
            }
        });
    }
}
function RNAjax(id, action) {
    if (confirm("Bạn có muốn thực hiện?")) {
        $.get('/AjaxData/' + action + '/' + id, function (data) {
            if (data == "1") {
                alert("Thay đổi thành công.");
            } else {
                alert("Thay đổi thất bại.");
            }
        });
    }
}

function RNMBSetAuto(id) {
    RNAjax(id, "MbSetAuto");
    return false;
}

function ActionExport(hdaction, hdvalue, form) {
    $('#' + hdaction).val(hdvalue);
    if (confirm("Bạn có chắc chắn muốn thực hiện chức năng này?")) {
        $("#" + form).submit();
        return true;
    } else {
        return false;
    }
}
function ClearExport(hdaction) {
    $('#' + hdaction).val('');
}
function RNRes(fid, tid) {
    RNAjaxData(fid, tid, 'GetRes');
}
function RNOrg(fid, tid) {
    RNAjaxData(fid, tid, 'GetOrgs');
}
function RNMbSend(fid, tid) {
    RNAjaxData(fid, tid, 'GetMbsSend');
}
function RNMbSee(fid, tid) {
    RNAjaxData(fid, tid, 'GetMbsSee');
}

function RNGetDstrs(fid, tid) {
    RNAjaxData(fid, tid, 'GetDstrs');
}
function RNGetWds(fid, tid) {
    RNAjaxData(fid, tid, 'GetWds');
}
function RNGetSts(cid, did, tid) {
    var cityid = $('#' + cid).val();
    var districtid = 0;
    if (did.length > 0)
        districtid = $('#' + did).val();

    if (cityid > 0 || districtid > 0) {
        $.get('/AjaxData/GetSts?cid=' + cityid + '&did=' + districtid + "&wid=0", function (data) {
            $("#" + tid).empty().append('<option value="">- Chọn -</option>').append(data).trigger('change');
        });
    } else {
        $("#" + tid).empty().append('<option value="">- Chọn -</option>').trigger('change');
    }
}
 
function RNGetPrs(cid, did, tid) {
    var cityid = $('#' + cid).val();
    var districtid = $('#' + did).val();
    if (cityid > 0 || districtid > 0) {
        $.get('/AjaxData/GetPros?cid=' + cityid + '&did=' + districtid, function (data) {
            $("#" + tid).empty().append('<option value="">- Chọn -</option>').append(data).trigger('change');
        });
    } else {
        $("#" + tid).empty().append('<option value="">- Chọn -</option>').trigger('change');
    }
}
function RNAjaxData(fid, tid, fnc) {
    var id = $('#' + fid).val() == "" ? 0 : $('#' + fid).val();
    if (parseInt(id) > 0) {
        $.get('/AjaxData/' + fnc + '/' + id, function (data) {
            $("#" + tid).empty().append('<option value="">- Chọn -</option>').append(data).trigger('change');
        });
    }
    else
    {
        $("#" + fid).change(function () {

            if (parseInt(id) > 0) {
                $.get('/AjaxData/' + fnc + '/' + id, function (data) {
                    $("#" + tid).empty().append('<option value="">- Chọn -</option>').append(data).trigger('change');
                });
            } else {
                $("#" + tid).empty().append('<option value="">- Chọn -</option>').trigger('change');
            }
        });
    }

   
}

function DoCheck(control, check) {
    for (var i = 0; i < control.length; i++) {
        if (control[i].type.toLowerCase() == "checkbox" && control[i].id.indexOf('chk') != -1) {
            control[i].checked = check;
        }
    }
}
function DoCheckBox(obj) {
    var control = document.getElementsByTagName("input");
    DoCheck(control, obj.checked);
}
function RNGetJobSimilar(fromid, toid) {
    var key = $('#' + fromid).val() == "" ? "" : $('#' + fromid).val();
    if (key != "" && key.length >= 10) {
        $.get('/AjaxData/GetJobSimilar?key=' + key, function (data) {
            if (data != "") {
                $("#" + toid).empty().html(data);
                $("#" + toid).show();
            } else {
                $("#" + toid).hide();
            }
        });
    } else {
        $("#" + toid).empty();
        $("#" + toid).hide();
    }
}
function SetMinMax(dmi, vmi, dma, vma) {
    $("#" + dmi).val(vmi);
    $("#" + dma).val(vma);
}
function SetValue(d, v) {
    $("#" + d).val(v);
}
function RNShowRdImg(id, tit) {
    if (parseInt(id) > 0) {
        var subpath = $('#hdSubpath' + id).val();
        var tag = "rnimginfo_" + id;
        var ishave = $('#' + tag).html();
        if (ishave == "") {
            $.get('/AjaxData/GetImgs/' + id + "?vn=_imgs&ym=" + subpath + "&tit=" + tit, function (data) {
                $('#' + tag).html(data);
                return false;
            });
        }
    }
    return false;
}
function RdIsShow(cid, toid) {
    var text = $("#" + cid + " option:selected").text();
    if (text.indexOf('Đất') >= 0) {
        $("#" + toid).hide();
    } else
        $("#" + toid).show();
}
function RNShowHis(id, tid) {
    if (parseInt(id) > 0 && parseInt(tid) > 0) {
        var tag = "rnhistinfo_" + id;
        var ishave = $('#' + tag).html();
        if (ishave == "" && $('#' + tag).length > 0) {
            $.get('/AjaxData/GetHts/' + id + '?tid=' + tid + '&vn=_Hts', function (data) {
                $('#' + tag).html(data);
                return false;
            });
        }
    }
    return false;
}
function RNShowHc(id, tid) {
    if (parseInt(id) > 0 && parseInt(tid) > 0) {
        var tag = "rnhcinfo_" + id;
        var ishave = $('#' + tag).html();
        if (ishave == "" && $('#' + tag).length > 0) {
            $.get('/AjaxData/GetHcs/' + id + '?tid=' + tid + '&vn=_Hcs', function (data) {
                $('#' + tag).html(data);
                return false;
            });
        }
    }
    return false;
}
function RNGetTasks(id, tid) {
    if (parseInt(id) > 0 && parseInt(tid) > 0) {
        var tag = "rntaskinfo_" + id;
        var ishave = $('#' + tag).html();
        if (ishave == "" && $('#' + tag).length > 0) {
            $.get('/AjaxData/GetTasks/' + id + '?tid=' + tid + '&vn=_DTsk', function (data) {
                $('#' + tag).html(data);
                return false;
            });
        }
    }
    return false;
}
function RNShowRvs(id,vn, tid) {
    if (parseInt(id) > 0 && parseInt(tid) > 0) {
        var tag = "rnrvinfo_" + id;
        var ishave = $('#' + tag).html();
        if (ishave == "" && $('#' + tag).length > 0) {
            $.get('/AjaxData/GetRvs/' + id + '?tid=' + tid + '&vn='+vn, function (data) {
                $('#' + tag).html(data);
                return false;
            });
        }
    }
    return false;
}
function RNSendHc() {
    var Note = $("#Hc_Note").val();
    var HId = $("#Hc_HId").val();
    var TId = $("#Hc_TId").val();
    var EvaId = $("#Hc_EvaId").val();
    var SDate = $("#Hc_SDate").val();
    var SInfo = $("#Hc_SInfo").val();

    if (Note == "" || HId == "" || TId == "") {
        alert("Vui lòng nhập dữ liệu chăm sóc.");
        return false;
    }
    var url = "/AjaxData/SaveHc";
    $("#rncontent").hide();
    $("#rnloading").show();
    $.post(url, {
        Note: Note,
        HId: HId,
        TId: TId,
        EvaId: EvaId,
        SDate: SDate,
        SInfo: SInfo
    }, function (data) {
        if (data == true) {
            alert("Lưu dữ liệu thành công!");
            $("#Hc_Note").val("");
            $("#Hc_HId").val("");
            $("#Hc_TId").val("");
            $("#Hc_EvaId").val("");
            $("#Hc_SDate").val("");
            $("#Hc_SInfo").val("");
            location.reload();
        } else {
            alert("Lưu dữ liệu thất bại!");
            $("#rncontent").show();
            $("#rnloading").hide();
        }
    });
    return false;
}
function RNShowDImgs(n) {
    var tag = "rndimgs";
    var ishave = $('#' + tag).html();
    if (ishave == "" && $('#' + tag).length > 0) {
        var url = '/AjaxData/GetDImgs?n=' + n + '&vn=_DImgs';
        $.get(url, function (data) {
            $('#' + tag).html(data);
            return false;
        });
    }
    return false;
}
function RNShowWRds() {
    var tag = "rnwrds";
    var ishave = $('#' + tag).html();
    if (ishave == "" && $('#' + tag).length > 0) {
        var url = '/AjaxData/GetWRds?vn=_Rds';
        $.get(url, function (data) {
            $('#' + tag).html(data);
            return false;
        });
    }
    return false;
}
function RNShowRts() {
    var tag = "rnrts";
    var ishave = $('#' + tag).html();
    if (ishave == "" && $('#' + tag).length > 0) {
        var url = '/AjaxData/GetRts?vn=_Rts';
        $.get(url, function (data) {
            $('#' + tag).html(data);
            return false;
        });
    }
    return false;
}
function RNShowTasks() {
    var tag = "rntks";
    var ishave = $('#' + tag).html();
    if (ishave == "" && $('#' + tag).length > 0) {
        var url = '/AjaxData/GetTks?vn=_Tsk';
        $.get(url, function (data) {
            $('#' + tag).html(data);
            return false;
        });
    }
    return false;
}
function RdCheckExist(t) {
    var n = $('#Rd_Hnu').val();
    var s = n + " " + $('#Rd_Strn').val();
    var url = "/AjaxData/ValidateRdExist?t=" + t + "&s=" + s;
    if (t != "") {
        $.get(url, function (data) {
            if (data == true) {
                alert("Dữ liệu đã tồn tại. Vui lòng kiểm tra lại địa chỉ hoặc số điện thoại trong kho");
                return false;
            }
            else
            {
                $("#adminForm").submit();
                return true;
            }
        });
    } else {
        return true;
        //alert("Vui lòng kiểm tra lại số điện thoại.");
        //return false;
    }
    return false;
}
function DmCheckExist(t) {

    var s = $("#ddlStrIds option:selected").text();
    if (s == "") s = $("#ddlDIds option:selected").text();
    var cid = $("#Dm_CId").val();
    var url = "/AjaxData/ValidateDmExist?t=" + t + "&cid=" + cid + "&s=" + s;
    if (t != "") {
        $.get(url, function (data) {
            if (data == true) {
                alert("Dữ liệu đã tồn tại. Vui lòng kiểm tra lại thông tin khách hàng trong kho");
                return false;
            }
            else {
                $("#adminForm").submit();
                return true;
            }
        });
    }
    return false;
}
function RtCheckExist(id) {
    var s = $("#Rt_RDate").val();
    if (s == "") {
        alert("Bạn chưa chọn ngày báo cáo công việc");
        return false;
    }
    var url = "/AjaxData/ValidateRtExist?id=" + id + "&d=" + s;
    if (s != "") {
        $.get(url, function (data) {
            if (data == true) {
                alert("Báo cáo công việc đã tồn tại. Vui lòng kiểm tra lại thông tin");
                return false;
            }
            else {
                $("#adminForm").submit();
                return true;
            }
        });
    }
    return false;
}
//lay danh sach rds tu dmid
function RNShowSgRds(dmid, sid) {
    var tag = "rnsgrds";
    if ($('#' + tag).length > 0 && sid > 0) {
        var url = '/AjaxData/GetSugRds/' + dmid + '?sid=' + sid;
        $.get(url, function (data) {
            $('#' + tag).html(data);
            return false;
        });
    }
    return false;
}
//Lay danh sach goi y dms tu rdid
function RNShowSgDms(rdid, sid) {
    var tag = "rnsgdms";
    if ($('#' + tag).length > 0 && sid > 0) {
        var url = '/AjaxData/GetSugDm/' + rdid + '?sid=' + sid;
        $.get(url, function (data) {
            $('#' + tag).html(data);
            return false;
        });
    }
    return false;
}
//Api
function checkall(chkallid, chkitem, hdvalue) {
    $("#" + chkallid).click(function () {
        $("input[name=" + chkitem + "]").not(this).prop('checked', this.checked);
        if (this.checked) {
            var checkedValues = $("input[name=" + chkitem + "]:checked").map(function () {
                return this.value;
            }).get();
            $("#" + hdvalue).val(checkedValues);
        } else $("#" + hdvalue).val("");
    });
}
function checkitem(chkitem, hdvalue) {
    var checkedValues = $("input[name=" + chkitem + "]:checked").map(function () {
        return this.value;
    }).get();
    $("#" + hdvalue).val(checkedValues);
}
function RNSendRdc(SId) {

    var Content = $("#hdContent_" + SId).html();
    var Title = $("#hdTitle_" + SId).html();
    var Price = $("#hdPrice_" + SId).html();
    var RawPrice = $("#hdRawPrice_" + SId).html();
    var CatName = $("#hdCatName_" + SId).html();
    var CatId = $("#hdCatId_" + SId).html();
    var CityId = $("#hdCityId_" + SId).html();
    var CityName = $("#hdCityName_" + SId).html();
    var ContactName = $("#hdContactName_" + SId).html();
    var EmailStr = $("#hdEmailStr_" + SId).html();
    var PhoneStr = $("#hdPhoneStr_" + SId).html();
    var ADate = $("#hdADate_" + SId).html();

    var DistId = $("#hdDistId_" + SId).html();
    var DistName = $("#hdDistName_" + SId).html();
    var Road = $("#hdRoad_" + SId).html();
    var Project = $("#hdProject_" + SId).html();
    var Address = $("#hdAddress_" + SId).html();
    var AreaInt = $("#hdAreaInt_" + SId).html();

    if (Title == "" || PhoneStr == "") {
        alert("Dữ liệu chuyển không tồn tại");
        return false;
    }
    var url = "/AjaxData/SaveRdc";
    $.post(url, {
        id: SId,
        Content: Content,
        CatId: CatId,
        Price: Price,
        RawPrice: RawPrice,
        Title: Title,
        CatName: CatName,
        CityId: CityId,
        CityName: CityName,
        ContactName: ContactName,
        Email: EmailStr,
        Phone: PhoneStr,
        Road: Road,
        DistId: DistId,
        DistName: DistName,
        Project: Project,
        Address: Address,
        AreaInt: AreaInt,
        ADate: ADate
    }, function (data) {
        if (data == true) {
            alert("Chuyển thông tin thành công!");
        } else {
            alert("Chuyển thông tin không thành công!");
        }
    });
    return false;
}
function RNSendManyRdc() {

    if (confirm("Bạn có chắc chắn muốn chuyển tin sang kho Bất động sản?")) {
        var ids = $("#hdChecked").val();
        if (ids == "") {
            alert("Vui lòng chọn danh sách tin cần chuyển");
            return false;
        }
        var arr = ids.split(',');
        if (arr.length <= 0) {
            alert("Bạn chưa chọn tin cần chuyển");
            return false;
        }
        var ns = 0;
        var nf = 0;
        for (i = 0; i < arr.length; i++) {
            var SId = arr[i];
            if (SId != '') {
                var Content = $("#hdContent_" + SId).html();
                var Title = $("#hdTitle_" + SId).html();
                var Price = $("#hdPrice_" + SId).html();
                var RawPrice = $("#hdRawPrice_" + SId).html();
                var CatName = $("#hdCatName_" + SId).html();
                var CatId = $("#hdCatId_" + SId).html();
                var CityId = $("#hdCityId_" + SId).html();
                var CityName = $("#hdCityName_" + SId).html();
                var ContactName = $("#hdContactName_" + SId).html();
                var EmailStr = $("#hdEmailStr_" + SId).html();
                var PhoneStr = $("#hdPhoneStr_" + SId).html();
                var ADate = $("#hdADate_" + SId).html();

                var DistId = $("#hdDistId_" + SId).html();
                var DistName = $("#hdDistName_" + SId).html();
                var Road = $("#hdRoad_" + SId).html();
                var Project = $("#hdProject_" + SId).html();
                var Address = $("#hdAddress_" + SId).html();
                var AreaInt = $("#hdAreaInt_" + SId).html();
                var url = "/AjaxData/SaveRdc";
                $.post(url, {
                    id: SId,
                    Content: Content,
                    CatId: CatId,
                    Price: Price,
                    RawPrice: RawPrice,
                    Title: Title,
                    CatName: CatName,
                    CityId: CityId,
                    CityName: CityName,
                    ContactName: ContactName,
                    Email: EmailStr,
                    Phone: PhoneStr,
                    Road: Road,
                    DistId: DistId,
                    DistName: DistName,
                    Project: Project,
                    Address: Address,
                    AreaInt: AreaInt,
                    ADate: ADate
                }, function (data) {
                    if (data == true) {
                        ns += 1;
                    } else {
                        nf += 1;
                    }
                });
            }
        }
        alert("Chuyển dữ liệu sang kho hoàn thành");
        return false;
    }
}
function RNMbSalary() {
    var sid = $('#Sa_SId').val();
    var m = $('#Sa_Month').val();
    var y = $('#Sa_Year').val();
    if (sid > 0 && m > 0 && y > 0) {
        var url = "/AjaxData/GetMbSa/" + sid + "?m=" + m + "&y=" + y;
        $.get(url, function (data) {
            if (data != null) {
                $("#Sa_Sb").val(data.Item1);
                $("#Sa_Nd").val(data.Item2);
                $("#Sa_Sbr").val(data.Item3);
                $("#Sa_V1").val(data.Item4);
                $("#Sa_V2").val(data.Item5);
                $("#Sa_V3").val(data.Item6);
                $("#Sa_Tt").val(data.Item7);
                RNShowMoney('Sa_Tt', 'Show_Sa_Tt');
                return false;
            }
        });
    } else {
        $("#Sa_Sb").val(0);
        $("#Sa_Nd").val(0);
        $("#Sa_Sbr").val(0);
        $("#Sa_V1").val(0);
        $("#Sa_V2").val(0);
        $("#Sa_V3").val(0);
        $("#Sa_Tt").val(0);
        RNShowMoney('Sa_Tt', 'Show_Sa_Tt');
    }
    return false;
}
function GetSalaryTotal(msid, mdid, mbsdid, mv1, mv2,kpi, mtt) {

    var s1 = $('#' + msid).val() == "" ? 0 : $('#' + msid).val();
    var nd = $('#' + mdid).val() == "" ? 0 : $('#' + mdid).val();
    var sbd = 0;
    if (nd > 0) {
        sbd = s1 * nd / 26;
        $('#' + mbsdid).attr('value', sbd.toFixed(0));
        $('#' + mbsdid).val(sbd.toFixed(0));
    }
    var v1 = $('#' + mv1).val() == "" ? 0 : $('#' + mv1).val();
    var v2 = $('#' + mv2).val() == "" ? 0 : $('#' + mv2).val();
    var v3 = $('#' + kpi).val() == "" ? 0 : $('#' + kpi).val();

    var tt = sbd + parseFloat(v1) + parseFloat(v2) + parseFloat(v3);
    $('#' + mtt).attr('value', tt.toFixed(0));
    $('#' + mtt).val(tt.toFixed(0));
    RNShowMoney(mtt, 'Show_' + mtt);
}   
function RNMbTran() {
    var uname = $('#Cash_FCby').val();
    var am = $('#Cash_Amount').val();
    if (am > 0 && uname!='') {
        var url = "/AjaxData/GetMbTran?un=" + uname;
        $.get(url, function (data) {
            if (data != null) {
                $("#Cash_FCus").val((am * data).toFixed(0));
                RNShowMoney('Cash_FCus', 'Show_Cash_FCus');
                $('#Cash_FPro').val((am - (am * data)).toFixed(0));
                return false;
            }
        });
    } else {
        $("#Cash_FCus").val(am * data);
        RNShowMoney('Cash_FCus', 'Show_Cash_FCus');
    }
    return false;
}
function RNMbSTran() {
    var uname = $('#Cash_FCby').val();
    var sby = $('#Cash_FSby').val();
    var am = parseFloat($('#Cash_Amount').val());
    var fcus = parseFloat($('#Cash_FCus').val());
    var fsou =0;

    if (am > 0 && uname != "" && sby != "") {
        if (uname != sby && fsou<=0) {
            fsou = (am * 0.12).toFixed(0);
            var f10 = am * 0.1;
            $('#Cash_FSou').val(fsou);
            if (fcus > f10) {
                $('#Cash_FCus').val((fcus - f10).toFixed(0));
            }
            var fpro = am - (fcus - f10 + parseFloat(fsou));
            $('#Cash_FPro').val(fpro.toFixed(0));
        }        
    }
    RNShowMoney('Cash_FCus', 'Show_Cash_FCus');
    RNShowMoney('Cash_FPro', 'Show_Cash_FPro');
    RNShowMoney('Cash_FSou', 'Show_Cash_FSou');
}
function RNSendRv() {
    var RId = $("#Rv_RId").val();
    var DId = $("#Rv_DId").val();
    var DFb = $("#Rv_DFb").val();
    var RFb = $("#Rv_RFb").val();
    var Rsult = $("#Rv_Rsult").val();

    if (RId == "" || DId == "" || Rsult=="") {
        alert("Vui lòng nhập dữ liệu kết quả và đánh giá.");
        return false;
    }
    var url = "/AjaxData/SaveRv";
    $("#rncontent").hide();
    $("#rnloading").show();
    $.post(url, {
        RId: RId,
        DId: DId,
        DFb: DFb,
        RFb: RFb,
        Rsult: Rsult
    }, function (data) {
        if (data == true) {
            alert("Lưu dữ liệu thành công!");
            $("#Rv_RId").val("");
            $("#Rv_DId").val("");
            $("#Rv_DFb").val("");
            $("#Rv_RFb").val("");
            $("#Rv_Rsult").val("");
            location.reload();
        } else {
            alert("Lưu dữ liệu thất bại!");
            $("#rncontent").show();
            $("#rnloading").hide();
        }
    });
    return false;
}