function eShowBlockUI()
{
    $.blockUI({ css: { 
        border: 'none',
        padding: '15px',
        backgroundColor: '#000',
        '-webkit-border-radius': '10px',
        '-moz-border-radius': '10px',
        zindex:'100',
        opacity: .5,
        color: '#fff'
    } });
}

function eHideBlockUI()
{
    $.unblockUI();  
}

function eAlert(text, reload, mtitle,mtheme,mtype) {
    mtitle = typeof mtitle !== 'undefined' ? mtitle : 'Konfirmasi.';
    mtheme = typeof mtheme !== 'undefined' ? mtheme : 'supervan';       // 'light', 'dark', 'material', 'bootstrap'
    mtype  = typeof mtype !== 'undefined' ? mtype : 'default';       // 'default','blue, green, red, orange, purple & dark'

    $.confirm({
        type: mtype,
        theme: mtheme,
        title: '<i class="fa fa-info-circle" ></i> ' + mtitle,
        content: text,
        columnClass: 'col-md-offset-2 col-md-8 col-xs-offset-0 col-xs-12 text-left',
        buttons: {
            OK: {
                text: '<i class="fa fa-check"></i>&nbsp;&nbsp;OK',
                btnClass: 'btn-primary',
                action: function() {
                    if (reload.length > 1) {
                        window.location = reload;
                    }
                }
            }
        }
    });
}    