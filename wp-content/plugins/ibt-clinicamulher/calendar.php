<section id="calendar-section" class="ibt_master_section_loading">
		<div class="container" style="">
			<div class="row">
				<div class="col-xs-12">
					<div class="content">
				    <div class="calendar-container mb-2">
				      <div class="calendar"> 
				        
					 
					 	<!-- <div class="year-header"> 
				          <span class="left-button fa fa-chevron-left" id="calendar_left_button"> </span> 
				          <span class="year" id="year_calendar"></span> 
				          <span class="right-button fa fa-chevron-right" id="calendar_right_button"> </span>
				        </div>  -->

						<div class="year-nav">
							<button aria-label="Ano anterior" id="calendar_left_button">
								<svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M10 3L5 8L10 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
							</button>
							<span class="year-label"  id="year_calendar" ></span>
							<button aria-label="Próximo ano" id="calendar_right_button">
								<svg width="16" height="16" viewBox="0 0 16 16" fill="none"><path d="M6 3L11 8L6 13" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
							</button>
						</div>

						<div class="container" style="months-table">
							<div class="months-row row">
								<div class="month col-2 "><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][0] ?></div>
								<div class="month col-2 "><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][1] ?></div>
								<div class="month col-2 "><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][2] ?></div>
								<div class="month col-2 "><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][3] ?></div>
								<div class="month col-2 "><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][4] ?></div>
								<div class="month col-2 "><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][5] ?></div>
								<div class="month col-2 "><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][6] ?></div>
								<div class="month col-2 "><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][7] ?></div>
								<div class="month col-2 "><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][8] ?></div>
								<div class="month col-2 "><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][9] ?></div>
								<div class="month col-2 "><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][10] ?></div>
								<div class="month col-2 "><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][11] ?></div>
							</div>
						</div>

				        <!-- <table class="months-table"> 
				          <tbody>
				            <tr class="months-row">
				              <td class="month"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][0] ?></td> 
				              <td class="month"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][1] ?></td> 
				              <td class="month"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][2] ?></td> 
				              <td class="month"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][3] ?></td> 
				              <td class="month"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][4] ?></td> 
				              <td class="month"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][5] ?></td> 
				              <td class="month"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][6] ?></td>
				              <td class="month"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][7] ?></td> 
				              <td class="month"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][8] ?></td> 
				              <td class="month"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][9] ?></td>          
				              <td class="month"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][10] ?></td>
				              <td class="month"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month'][11] ?></td>
				            </tr>
				          </tbody>
				        </table>  -->


						
				        
				        <div class="weekdays">
				          <span class="weekday"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['week'][0] ?></span> 
				          <span class="weekday"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['week'][1] ?></span> 
				          <span class="weekday"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['week'][2] ?></span> 
				          <span class="weekday"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['week'][3] ?></span> 
				          <span class="weekday"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['week'][4] ?></span> 
				          <span class="weekday"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['week'][5] ?></span> 
				          <span class="weekday"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['week'][6] ?></span>
				        </div> 
				        <div class="frame"> 
				          <table class="dates-table w-100"> 
			              <tbody class="tbody">             
			              </tbody> 
				          </table>
				        </div> 
				      </div>
				    </div>

				</div>
			</div>
			<div class="row">
				<div class="col-12">
					<div class="events-container-caption mt-1" style="display:none;" id="available_times_date">
                		
						<h2 class="time-section-title"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['message']['available_times'] ?></h2>
  						<p class="time-section-date">
							<span class="weekdays_label"></span>, <span class="month_days_label"></span> de <span class="months_label"></span>
						</p>


            		</div>

					<div class='not-event-card mt-1 slots_medicos_identifier  '>
						<?php 
							echo _LANG_MULHER[IBT_LANG_CLINICAMULHER]['message']['unavailable_times'];
						?>
					</div>


										
					<div id="js_translate" style="display: none;">
						<span id="js_translate_available_times_select"><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['message']['available_times_select'] ?></span>
					</div> 


					<div id="calendar-slots-container">
												
										</div> <!-- calendar-slots-container -->
										
					<div class="events-container text-center" ><?= _LANG_MULHER[IBT_LANG_CLINICAMULHER]['message']['available_times_select'] ?></div>
				</div>
			</div>
		</div>
	</section>
	<div id="calendar-loading" style="justify-content: center; position: absolute; top: 120px; width: 100%; text-align: center;" id="">
		<img src="<?= plugin_dir_url(__FILE__) ?>assets/images/carregando.gif" alt="Loading..." style="max-width: 70px; height: auto;" />
	</div>


<script>
var ajax_url = "<?= admin_url('admin-ajax.php') ?>"; // url para requisições AJAX para o WordPress, usada para buscar os slots disponíveis para o calendário em Salesforce 

var event_data = {"events":[]}; // Variável global para armazenar os eventos (slots) do calendário

var weekdays = <?= json_encode(_LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['week_full']) ?>;
var months_full = <?= json_encode(_LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month_full']) ?>;
var month_days = <?= json_encode(_LANG_MULHER[IBT_LANG_CLINICAMULHER]['labels']['month_days']) ?>;
<?php
$_ibt_cm_fields_map = [];
foreach ( IBT_PLUGIN_CLINICAMULHER_FORM_FIELD_IDS as $_ibt_cm_line ) {
    if ( strpos( $_ibt_cm_line, '|' ) !== false ) {
        [ $_ibt_cm_fid, $_ibt_cm_fname ] = explode( '|', $_ibt_cm_line, 2 );
        $_ibt_cm_fields_map[ trim( $_ibt_cm_fid ) ][] = trim( $_ibt_cm_fname );
    } else {
        $_ibt_cm_fields_map['*'][] = $_ibt_cm_line;
    }
}
?>
var ibt_mulher_form_fields_map = <?= json_encode( $_ibt_cm_fields_map ) ?>;
</script>

