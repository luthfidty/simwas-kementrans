
<style type="text/css">
	.ui-datepicker-calendar thead th {
		padding: 0.25rem 0;
		text-align: center;
		font-size: 0.75rem;
		font-weight: 400;
		color: #78909C;
	}
	.ui-state-disabled {
		color: #546e7a;
	}
	.ui-datepicker-calendar tbody td {
		width: 2.5rem;
		line-height: 2rem;
		text-align: center;
		padding: 0;
	}
	.ui-datepicker-calendar tbody td a {
		display: block;
		border-radius: 0.25rem;
		line-height: 2rem;
		transition: 0.3s all;
		color: #ffc107;
		font-weight: 700;
		font-size: 0.875rem;
		text-decoration: none;
	}
	.ui-datepicker-calendar tbody td a:hover {
		background-color: #E0F2F1;
	}
	.ui-datepicker-calendar tbody td a.ui-state-active {
		background-color: #009688;
		color: white;
	}
	.ui-datepicker-header a.ui-corner-all {
		cursor: pointer;
		position: absolute;
		top: 0;
		width: 2rem;
		height: 2rem;
		margin: 0.5rem;
		border-radius: 0.25rem;
		transition: 0.3s all;
	}
	.ui-datepicker-header a.ui-corner-all:hover {
		background-color: #ECEFF1;
	}
	.ui-datepicker-header a.ui-datepicker-prev {
		left: 0;
		background: url("data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMyIgaGVpZ2h0PSIxMyIgdmlld0JveD0iMCAwIDEzIDEzIj48cGF0aCBmaWxsPSIjNDI0NzcwIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik03LjI4OCA2LjI5NkwzLjIwMiAyLjIxYS43MS43MSAwIDAgMSAuMDA3LS45OTljLjI4LS4yOC43MjUtLjI4Ljk5OS0uMDA3TDguODAzIDUuOGEuNjk1LjY5NSAwIDAgMSAuMjAyLjQ5Ni42OTUuNjk1IDAgMCAxLS4yMDIuNDk3bC00LjU5NSA0LjU5NWEuNzA0LjcwNCAwIDAgMS0xLS4wMDcuNzEuNzEgMCAwIDEtLjAwNi0uOTk5bDQuMDg2LTQuMDg2eiIvPjwvc3ZnPg==");
		background-repeat: no-repeat;
		background-size: 0.5rem;
		background-position: 50%;
		transform: rotate(180deg);
	}
	.ui-datepicker-header a.ui-datepicker-next {
		right: 0;
		background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMyIgaGVpZ2h0PSIxMyIgdmlld0JveD0iMCAwIDEzIDEzIj48cGF0aCBmaWxsPSIjNDI0NzcwIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik03LjI4OCA2LjI5NkwzLjIwMiAyLjIxYS43MS43MSAwIDAgMSAuMDA3LS45OTljLjI4LS4yOC43MjUtLjI4Ljk5OS0uMDA3TDguODAzIDUuOGEuNjk1LjY5NSAwIDAgMSAuMjAyLjQ5Ni42OTUuNjk1IDAgMCAxLS4yMDIuNDk3bC00LjU5NSA0LjU5NWEuNzA0LjcwNCAwIDAgMS0xLS4wMDcuNzEuNzEgMCAwIDEtLjAwNi0uOTk5bDQuMDg2LTQuMDg2eiIvPjwvc3ZnPg==');
		background-repeat: no-repeat;
		background-size: 10px;
		background-position: 50%;
	}
	.ui-datepicker-header a>span {
		display: none;
	}
	.ui-datepicker-title {
		text-align: center;
		line-height: 2rem;
		margin-bottom: 0.25rem;
		font-size: 0.875rem;
		font-weight: 500;
		padding-bottom: 0.25rem;
	}
	.ui-datepicker-week-col {
		color: #78909C;
		font-weight: 400;
		font-size: 0.75rem;
	}
	.ui-datepicker select.ui-datepicker-month, .ui-datepicker select.ui-datepicker-year {
		width: 39%;
	}
	#ui-datepicker-div {
		display: none;
		background-color: #fff;
		border: 1px solid #ccc;
		box-shadow: 0 0.125rem 0.5rem rgba(0,0,0,0.1);
		margin-top: 0.25rem;
		border-radius: 0.5rem;
		padding: 0.5rem;
	}
	.lha {
		font-family: Arial, Helvetica, sans-serif;
		width: 21cm;
		min-height: 29.7cm;
		padding: 1cm;
		margin: 1cm auto;
		border: 1px #dadada solid;
		background: white;
		font-size: 12pt;
		line-height: 24px;
		color: #000;
		text-align: justify;
		box-shadow: 0 0 20px rgb(0 0 0 / 20%);
	}
	.table_risk {
		width: 100%;
		font-size: 8pt;
	}
	:-webkit-any(article,aside,nav,section) :-webkit-any(article,aside,nav,section) h1 {
		font-size: 1.17em;
		margin-block-start: 1em;
		margin-block-end: 1em;
	}
	.width_3_quarter {
		width: 95%;
		margin-right: 0;
	}
	.module {
		border: 1px solid #9BA0AF;
		width: 95%;
		margin: 3%;
		-webkit-border-radius: 5px;
		-moz-border-radius: 5px;
		border-radius: 5px;
		background: #ffffff;
	}
	.table_risk th {
		border: 1px #ccc solid;
		height: 34px;
		background: #F5F3BA;
	}
	th {
		display: table-cell;
		vertical-align: inherit;
		font-weight: bold;
		text-align: -internal-center;
	}
	dl, ol, ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	ol li {
		padding-left: 10px;
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem !important;
	}
  .fs18 {
    font-size: 18px !important;
  }
  .va-middle {
    vertical-align: middle;
  }
  .none-shadow {
    box-shadow: none;
    border: 1px solid rgba(0,0,0,.125);
  }
  .card-format {
    margin-bottom: 0.5rem;
    box-shadow: none;
    padding: 0.5rem!important;
    cursor: pointer;
    border: 1px solid rgba(0,0,0,.125);
  }
  .card-format:hover {
    box-shadow: none;
    border: 1px solid #ececec;
    background: #ececec;
    cursor: pointer;
  }
  .card-format-active {
    margin-bottom: 0.5rem;
    box-shadow: none;
    padding: 0.5rem!important;
    border: 1px solid #ececec;
    background: #ececec;
    cursor: pointer;
  }
</style>
<?php
if ($header->format_st == 1)
{
	$class_1  = 'card-format-active';
	$icon_1   = 'fa fa-check-circle fcblue';
	$class_2  = 'card-format';
	$icon_2   = 'fa fa-circle-o fcgrey';
	$class_3  = 'card-format';
	$icon_3   = 'fa fa-circle-o fcgrey';
	$class_4  = 'card-format';
	$icon_4   = 'fa fa-circle-o fcgrey';
	$class_5  = 'card-format';
	$icon_5   = 'fa fa-circle-o fcgrey';
	$class_6  = 'card-format';
	$icon_6   = 'fa fa-circle-o fcgrey';
}
else if ($header->format_st == 2)
{
	$class_1  = 'card-format';
	$icon_1   = 'fa fa-circle-o fcgrey';
	$class_2  = 'card-format-active';
	$icon_2   = 'fa fa-check-circle fcblue';
	$class_3  = 'card-format';
	$icon_3   = 'fa fa-circle-o fcgrey';
	$class_4  = 'card-format';
	$icon_4   = 'fa fa-circle-o fcgrey';
	$class_5  = 'card-format';
	$icon_5   = 'fa fa-circle-o fcgrey';
	$class_6  = 'card-format';
	$icon_6   = 'fa fa-circle-o fcgrey';
}
else if ($header->format_st == 3)
{
	$class_1  = 'card-format';
	$icon_1   = 'fa fa-circle-o fcgrey';
	$class_2  = 'card-format';
	$icon_2   = 'fa fa-circle-o fcgrey';
	$class_3  = 'card-format-active';
	$icon_3   = 'fa fa-check-circle fcblue';
	$class_4  = 'card-format';
	$icon_4   = 'fa fa-circle-o fcgrey';
	$class_5  = 'card-format';
	$icon_5   = 'fa fa-circle-o fcgrey';
	$class_6  = 'card-format';
	$icon_6   = 'fa fa-circle-o fcgrey';
}
else if ($header->format_st == 4)
{
	$class_1  = 'card-format';
	$icon_1   = 'fa fa-circle-o fcgrey';
	$class_2  = 'card-format';
	$icon_2   = 'fa fa-circle-o fcgrey';
	$class_3  = 'card-format';
	$icon_3   = 'fa fa-circle-o fcgrey';
	$class_4  = 'card-format-active';
	$icon_4   = 'fa fa-check-circle fcblue';
	$class_5  = 'card-format';
	$icon_5   = 'fa fa-circle-o fcgrey';
	$class_6  = 'card-format';
	$icon_6   = 'fa fa-circle-o fcgrey';
}
else if ($header->format_st == 5)
{
	$class_1  = 'card-format';
	$icon_1   = 'fa fa-circle-o fcgrey';
	$class_2  = 'card-format';
	$icon_2   = 'fa fa-circle-o fcgrey';
	$class_3  = 'card-format';
	$icon_3   = 'fa fa-circle-o fcgrey';
	$class_4  = 'card-format';
	$icon_4   = 'fa fa-circle-o fcgrey';
	$class_5  = 'card-format-active';
	$icon_5   = 'fa fa-check-circle fcblue';
	$class_6  = 'card-format';
	$icon_6   = 'fa fa-circle-o fcgrey';
}
else
{
	$class_1  = 'card-format';
	$icon_1   = 'fa fa-circle-o fcgrey';
	$class_2  = 'card-format';
	$icon_2   = 'fa fa-circle-o fcgrey';
	$class_3  = 'card-format';
	$icon_3   = 'fa fa-circle-o fcgrey';
	$class_4  = 'card-format';
	$icon_4   = 'fa fa-circle-o fcgrey';
	$class_5  = 'card-format';
	$icon_5   = 'fa fa-circle-o fcgrey';
	$class_6  = 'card-format-active';
	$icon_6   = 'fa fa-check-circle fcblue';
}
?>
<section class="content">
	<div class="container-fluid">
		<div class="row" style="align-items: flex-start;">
      <!-- Setting Action -->
			<div class="col-sm-3" style="position: sticky;top: 5rem;">
				<div class="card none-shadow">
					<div class="card-header p-2">
						<h3 class="card-title fs14 ffRoboto"><i class="fas fa-gear fcgrey"></i> Setting <?=$toolbar_title?></h3>
					</div>
					<div class="card-body p-2">
            <div class="row">
              <div class="col-sm-12">
                <h6 class="fw800">AKSI SURAT TUGAS :</h6>
                <div class="card card-format">
                	<h5 class="card-title fs14 fw200 ffRoboto"> Ubah Surat Tugas</h5>
                </div>
                <div class="card card-format">
                	<h5 class="card-title fs14 fw200 ffRoboto"> Tambah Peserta</h5>
                </div>
                <div class="card card-format">
                	<h5 class="card-title fs14 fw200 ffRoboto"> Ubah / Hapus Peserta</h5>
                </div>
                <div class="card card-format">
                	<h5 class="card-title fs14 fw200 ffRoboto"> Urutkan Peserta</h5>
                </div>
                <div class="card card-format">
                	<h5 class="card-title fs14 fw200 ffRoboto"> Manage Susunan Acara</h5>
                </div>
                <div class="card card-format">
                	<h5 class="card-title fs14 fw200 ffRoboto"> Mapping PKPT / PKPP</h5>
                </div>
                <div class="card card-format">
                	<h5 class="card-title fs14 fw200 ffRoboto"> Mapping Ruangan Peserta</h5>
                </div>
                <div class="card card-format">
                  <h5 class="card-title fs14 fw200 ffRoboto"> Mapping Tanggal Peserta</h5>
                </div>
                <div class="card card-format">
                  <h5 class="card-title fs14 fw200 ffRoboto"> Mapping Anggaran Peserta</h5>
                </div>
                <div class="card card-format">
                	<h5 class="card-title fs14 fw200 ffRoboto"> Cetak Surat Tugas</h5>
                </div>
                <div class="card card-format">
                  <h5 class="card-title fs14 fw200 ffRoboto"> Export Word Surat Tugas</h5>
                </div>
                <div class="card card-format">
                  <h5 class="card-title fs14 fw200 ffRoboto"> Unggah Surat Tugas TTE</h5>
                </div>
              </div>
              <div class="col-sm-12 hr-dash my-2"></div>
              <div class="col-sm-12">
                <h6 class="fw800">FORMAT SURAT TUGAS :</h6>
                <div class="card <?=$class_1?>">
                	<h5 class="card-title fs14 fw200 ffRoboto"><i class="<?=$icon_1?> fs18 va-middle mr-1"></i> Format Surat Tugas I</h5>
                </div>
                <div class="card <?=$class_2?>">
                	<h5 class="card-title fs14 fw200 ffRoboto"><i class="<?=$icon_2?> fs18 va-middle mr-1"></i> Format Surat Tugas II</h5>
                </div>
                <div class="card <?=$class_3?>">
                	<h5 class="card-title fs14 fw200 ffRoboto"><i class="<?=$icon_3?> fs18 va-middle mr-1"></i> Format Surat Tugas III</h5>
                </div>
                <div class="card <?=$class_4?>">
                	<h5 class="card-title fs14 fw200 ffRoboto"><i class="<?=$icon_4?> fs18 va-middle mr-1"></i> Format Surat Tugas IV</h5>
                </div>
                <div class="card <?=$class_5?>">
                	<h5 class="card-title fs14 fw200 ffRoboto"><i class="<?=$icon_5?> fs18 va-middle mr-1"></i> Format Surat Tugas Lembur</h5>
                </div>
                <div class="card <?=$class_6?>">
                	<h5 class="card-title fs14 fw200 ffRoboto"><i class="<?=$icon_6?> fs18 va-middle mr-1"></i> Format Surat Tugas Belajar</h5>
                </div>
              </div>
              <!-- <div class="col-sm-12 hr-dash my-2"></div>
              <div class="col-sm-12">
                <h6 class="fw800">URUTKAN BERDASARKAN :</h6>
                <div class="card card-format">
                  <h5 class="card-title fs14 fw200 ffRoboto"><i class="fa fa-square-o fcgrey fs18 va-middle mr-1"></i> Pangkat & Golongan</h5>
                </div>
                <div class="card card-format">
                  <h5 class="card-title fs14 fw200 ffRoboto"><i class="fa fa-square-o fcgrey fs18 va-middle mr-1"></i> Jabatan</h5>
                </div>
                <div class="card card-format">
                	<h5 class="card-title fs14 fw200 ffRoboto"><i class="fa fa-square-o fcgrey fs18 va-middle mr-1"></i> Nama Peserta</h5>
                </div>
                <div class="card card-format">
                	<h5 class="card-title fs14 fw200 ffRoboto"><i class="fa fa-square-o fcgrey fs18 va-middle mr-1"></i> Bagian / Bidang</h5>
                </div>
              </div> -->
            </div>
					</div>
				</div>
			</div>

      <!-- Content Surat TUgas -->
      <div class="col-sm-9">
				<div class="card none-shadow">
          <div class="card-header p-2">
						<h3 class="card-title fs14 ffRoboto">Manage <?=$toolbar_title?></h3>
					</div>
					<div class="card-body p-0">
            <div id="content-st">
              <div class="ph-item m-0" style="padding: 50px 70px;">
                <div class="ph-col-2">
                  <div class="ph-picture"></div>
                </div>
                <div>
                  <div class="ph-row">
                    <div class="ph-col-2 empty"></div>
                    <div class="ph-col-10 big"></div>
                    <div class="ph-col-8 big empty"></div>
                    <div class="ph-col-4 big"></div>
                    <div class="ph-col-6 big empty"></div>
                    <div class="ph-col-6 big"></div>
                    <div class="ph-col-6 empty"></div>
                    <div class="ph-col-6"></div>
                    <div class="ph-col-4 empty"></div>
                    <div class="ph-col-8"></div>
                    <div class="ph-col-4 empty"></div>
                    <div class="ph-col-8"></div>
                  </div>
                </div>
                <div class="ph-col-12">
                  <div class="ph-row">
                    <div class="ph-col-12"></div>
                  </div>
                </div>
                <div class="ph-col-12">
                  <div class="ph-row">
                    <div class="ph-col-12 big empty"></div>
                    <div class="ph-col-4 big empty"></div>
                    <div class="ph-col-4 big"></div>
                    <div class="ph-col-4 big empty"></div>
                    <div class="ph-col-4 empty"></div>
                    <div class="ph-col-4"></div>
                    <div class="ph-col-4 empty"></div>
                  </div>
                </div>
                <div class="ph-col-2">
                  <div class="ph-row">
                    <div class="ph-col-12"></div>
                  </div>
                </div>
                <div class="ph-col-10">
                  <div class="ph-row">
                    <div class="ph-col-12"></div>
                  </div>
                </div>
                <div class="ph-col-2">
                  <div class="ph-row">
                    <div class="ph-col-12"></div>
                  </div>
                </div>
                <div class="ph-col-10">
                  <div class="ph-picture"></div>
                </div>
                <div class="ph-col-12">
                  <div class="ph-row">
                    <div class="ph-col-4 big empty"></div>
                    <div class="ph-col-4 big"></div>
                    <div class="ph-col-4 big empty"></div>
                  </div>
                </div>
                <div class="ph-col-2">
                  <div class="ph-row">
                    <div class="ph-col-12"></div>
                  </div>
                </div>
                <div class="ph-col-10">
                  <div class="ph-row">
                    <div class="ph-col-12"></div>
                  </div>
                </div>
                <div class="ph-col-2">
                  <div class="ph-row">
                    <div class="ph-col-12"></div>
                  </div>
                </div>
                <div class="ph-col-10">
                  <div class="ph-picture"></div>
                  <div class="ph-picture m-0"></div>
                </div>
                <div class="ph-col-12">
                  <div class="ph-row">
                    <div class="ph-col-12 big"></div>
                  </div>
                </div>
                <div class="ph-col-12">
                  <div class="ph-row">
                    <div class="ph-col-12 big empty"></div>
                    <div class="ph-col-12 big empty"></div>
                    <div class="ph-col-8 empty"></div>
                    <div class="ph-col-2"></div>
                    <div class="ph-col-2 empty"></div>
                    <div class="ph-col-8 empty"></div>
                    <div class="ph-col-4"></div>
                  </div>
                </div>
                <div class="ph-col-8">
                  <div class="ph-row">
                    <div class="ph-col-12 big empty"></div>
                  </div>
                </div>
                <div class="ph-col-2">
                  <div class="ph-picture"></div>
                </div>
                <div class="ph-col-2">
                  <div class="ph-row">
                    <div class="ph-col-12 big empty"></div>
                  </div>
                </div>
                <div class="ph-col-12">
                  <div class="ph-row">
                    <div class="ph-col-8 empty"></div>
                    <div class="ph-col-2"></div>
                    <div class="ph-col-2 empty"></div>
                    <div class="ph-col-12 big empty"></div>
                    <div class="ph-col-2"></div>
                    <div class="ph-col-10 empty"></div>
                    <div class="ph-col-4"></div>
                    <div class="ph-col-8 empty"></div>
                  </div>
                </div>
              </div>
            </div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
  function loadContent()
  {
    var internal_id = '<?=$internal_id?>';
    $.ajax({
      url: '<?php echo site_url(); ?>audit/manajemen/view_surat_tugas/'+btoa(internal_id),
      dataType: 'html',
      success: function(data) {
        setTimeout(function() {
          $('#content-st').html(data);
        }, 2000);
      },
    });
  }

	$(document).ready(function () {
    loadContent()
	});
</script>
