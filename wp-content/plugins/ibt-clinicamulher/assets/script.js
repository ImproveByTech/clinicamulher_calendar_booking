
jQuery( document ).ready( function( $ ) {
    //se estiver em página do admin, não carregar script
    if(window.location.pathname.split("wp-admin").length > 1) {
        return;
    }
     console.log("IBT Plugin loaded successfully!");
} );




async function clinica_mulher_init_calendar(teamId) {
    const url = ajax_url + `?action=clinica_mulher_ibt_get_slots&team_id=${teamId}`;
    console.log('Requisição para URL:', url);

    //add o loading
    jQuery( "#calendar-section" ).addClass("ibt_master_section_loading");
    jQuery( "#calendar-loading" ).css("display", "");
    
    try {
        const response = await fetch(url);
        if (!response.ok) throw new Error('Erro ao procurar slots');
        
        const data = await response.json();

        
        // No seu JSON, os dados agrupados por data estão em data.by_date
        // Se o objeto 'by_date' não existir diretamente, usamos 'all' e agrupamos manualmente.
        const slotsByDate = data.by_date;

        //variavel do calendar.php para ser usada no calendario script
        event_data["events"] = data.events;
        
        console.log('Dados recebidos:', data);

        renderCalendar(slotsByDate);
        
    } catch (error) {
        console.error('Falha na requisição:', error);
    }
}


/**
 * Função para renderizar o HTML dos slots (substituindo o loop PHP)
 */
function renderCalendar(slotsByDate) {
    const container = document.querySelector('#calendar-slots-container'); // Ajuste conforme o seu seletor real
    if (!container) return;

    //remove o loading
    jQuery( "#calendar-section" ).removeClass("ibt_master_section_loading");
    jQuery( "#calendar-loading" ).css("display", "none");


    let html = '';

    // Itera sobre cada data (equivalente ao foreach($slots_date as $date => $slots))
    Object.keys(slotsByDate).forEach(date => {
        const slots = slotsByDate[date];
        const formattedDate = slots[0].date; // d-m-Y vindo do JSON

        console.log(`Renderizando slots para a data: ${date} (${formattedDate})`, slots);
        console.log(`Renderizando slots ${date}`, slots);

        // FIX: display:none inline para evitar que TODOS os dias com slots fiquem visíveis
        // ao mesmo tempo enquanto init_full_calendar_wizard() não corre — provocava
        // #calendar-slots-container com altura de 14k+ px.
        html += `
            <div id="" class="slots_medicos_identifier slots_medicos_identifier_${date} " style="display:none;">
                <div class="row slot-medico">
                    <div class="col-12">
                        <div class="row mt-1">
                        ${slots.map(slot => `
                            <div class="col-2 col-lg-1 mb-2">
                               <div class="d-grid gap-2">
                                    <button type="button"
                                            class="btn btn-xs btn_with_slot btn_slot"
                                            id="${slot.id}"
                                            data-team="${slot.teamId}"
                                            data-time="${slot.time}">
                                        ${slot.time}
                                    </button>
                                </div>
                            </div>
                        `).join('')}
                            </div>
                    </div>

                </div>
            </div>
             `;
    });

    // FIX CRÍTICO: remover whitespace entre tags antes de injectar.
    // Sem isto, os newlines + espaços do template literal acima viram text nodes
    // que, com `white-space: pre-wrap` herdado de wrappers do FormCraft, são
    // renderizados como linhas vazias visíveis (somavam 14k+ px de altura ao
    // #calendar-slots-container, mesmo com todos os filhos em display:none).
    container.innerHTML = html.replace(/>\s+</g, '><');

    attachSlotEvents(); // Re-vincula eventos de clique aos novos botões gerados
    init_full_calendar_wizard(); //inicialização do calendário (deve ser chamado após renderizar os slots para garantir que os dados estejam disponíveis)
}


function attachSlotEvents() {
    jQuery( ".btn_with_slot" ).each( function() {
        jQuery( this ).on( "click", function(event) {
            var slot_id = "";
            if ( jQuery( this ).hasClass( "btn_slot" ) ) {
                jQuery( ".btn_with_slot" ).removeClass("btn_slot_selected").addClass("btn_slot");
                jQuery( this ).removeClass("btn_slot").addClass("btn_slot_selected");
                slot_id = jQuery( this ).attr("id");
            } else {
                jQuery( this ).removeClass("btn_slot_selected").addClass("btn_slot");
                slot_id = '';
            }

            console.log("Selected Slot ID: " + slot_id);

            // ibt_mulher_form_fields_map: {"*": ["fieldX"], "2": ["fieldY"]}
            // "*" → update in every form (and globally); "FORM_ID" → scope to form[data-id="FORM_ID"]
            var wildcardFields = ibt_mulher_form_fields_map["*"] || [];
            wildcardFields.forEach( function( fieldRef ) {
                jQuery( 'input[name="' + fieldRef + '"]' ).val( slot_id );
                jQuery( '[id="' + fieldRef + '"]' ).val( slot_id );
            });

            Object.keys( ibt_mulher_form_fields_map ).forEach( function( formId ) {
                if ( formId === "*" ) return;
                var fields = ibt_mulher_form_fields_map[ formId ];
                jQuery( 'form[data-id="' + formId + '"]' ).each( function() {
                    var $form = jQuery( this );
                    fields.forEach( function( fieldRef ) {
                        $form.find( 'input[name="' + fieldRef + '"]' ).val( slot_id );
                        $form.find( '[id="' + fieldRef + '"]' ).val( slot_id );
                    });
                });
            });
        });
    });
}







/**
 * FUNÇÕES DO CALENDÁRIO 
 */


var wizard_date_current = new Date();
function init_full_calendar_wizard(){ 
     jQuery('.slots_medicos_identifier').hide();

    var date = new Date();
    
    var today = wizard_date_current.getDate();
    // Set click handlers for DOM elements
    jQuery("#calendar_right_button").click({date: wizard_date_current}, next_month);
    jQuery("#calendar_left_button").click({date: wizard_date_current}, prev_month);
    jQuery(".month").click({date: wizard_date_current}, month_click);
    // Set current month as active
    jQuery(".months-row").children().eq(wizard_date_current.getMonth()).addClass("active-month");
    init_calendar(wizard_date_current);
    var events = check_events(today, wizard_date_current.getMonth()+1, wizard_date_current.getFullYear());
    //show_events(events, months[wizard_date_current.getMonth()], today);
}



// Initialize the calendar by appending the HTML dates
function init_calendar(date) {
    jQuery(".tbody").empty();
    jQuery(".events-container").empty();
    jQuery(".events-container").text(jQuery('#js_translate_available_times_select').text());
    var calendar_days = jQuery(".tbody");
    var month = date.getMonth();
    var year = date.getFullYear();
    var day_count = days_in_month(month, year);
    var row = jQuery("<tr class='table-row'></tr>");
    var today = date.getDate();
    // Set date to 1 to find the first day of the month
    date.setDate(1);
    var first_day = date.getDay();
    // 35+firstDay is the number of date elements to be added to the dates table
    // 35 is from (7 days in a week) * (up to 5 rows of dates in a month)
    for(var i=0; i<35+first_day; i++) {
        // Since some of the elements will be blank, 
        // need to calculate actual date from index
        var day = i-first_day+1;
        // If it is a sunday, make a new row
        if(i%7===0) {
            calendar_days.append(row);
            row = jQuery("<tr class='table-row'></tr>");
        }
        // if current index isn't a day in this month, make it blank
        if(i < first_day || day > day_count) {
            var curr_date = jQuery("<td class='table-date nil'>"+"</td>");
            row.append(curr_date);
        }   
        else {
            //se é domingo ou sábado
             if(i%7===0 || (i+1)%7===0) {
                var curr_date = jQuery("<td class='table-date weekend'>"+day+"</td>");
             }
            else {
                var curr_date = jQuery("<td class='table-date'>"+day+"<div class='availability-dot'></div></td>");
            }
            //var curr_date = jQuery("<td class='table-date weekend'>"+i+"</td>");
            
            var events = check_events(day, month+1, year);
            if(today===day && jQuery(".active-date").length===0) {
                //curr_date.addClass("active-date");
                //show_events(events, months[month], day);
            }
            // If this date has any events, style it with .event-date
            if(events.length!==0) {
                curr_date.addClass("event-date"); 
            }
            // Set onClick handler for clicking a date
            curr_date.click({events: events,year:year, month: months[month], day:day}, date_click);
            row.append(curr_date);
        }
    }
    // Append the last row and set the current year
    calendar_days.append(row);
    jQuery("#year_calendar").text(year);
}

// Get the number of days in a given month/year
function days_in_month(month, year) {
    var monthStart = new Date(year, month, 1);
    var monthEnd = new Date(year, month + 1, 1);
    return (monthEnd - monthStart) / (1000 * 60 * 60 * 24);    
}

// Event handler for when a date is clicked
function date_click(event) {
    if(!jQuery(this).hasClass("event-date")) return;
    jQuery(".events-container").show(250);
    jQuery("#dialog").hide(250);
    jQuery(".active-date").removeClass("active-date");
    jQuery(this).addClass("active-date");
    console.log('event.data',event.data);
    show_events(event.data.events, event.data.year, event.data.month, event.data.day);
};

// Event handler for when a month is clicked
function month_click(event) {
    jQuery(".events-container").show(250);
    jQuery("#dialog").hide(250);
    var date = event.data.date;
    jQuery(".active-month").removeClass("active-month");
    jQuery(this).addClass("active-month");
    var new_month = jQuery(".month").index(this);
    date.setMonth(new_month);
    init_calendar(date);
}

// Event handler for when the year right-button is clicked
function next_month(event) {
    jQuery("#dialog").hide(250);
    var current = event.data.date;

    console.log('wizard_date_current old',wizard_date_current);

     console.log('wizard_date_current mes',wizard_date_current.getMonth());
     console.log('wizard_date_current ano',wizard_date_current.getFullYear());

    var next = new Date();
    if (wizard_date_current.getMonth() == 11) {
        console.log('mes 11',wizard_date_current);
        var next = new Date(wizard_date_current.getFullYear() + 1, 0, 1);
    } else {
        console.log('mes normal',wizard_date_current);
        var next = new Date(wizard_date_current.getFullYear(), wizard_date_current.getMonth() + 1, 1);
    }

    wizard_date_current = next;

    console.log('wizard_date_current new',wizard_date_current);


    event.data.day = wizard_date_current.getDay();
    event.data.month = wizard_date_current.getMonth() + 1;
    event.data.year = wizard_date_current.getFullYear();

    console.log('event.data',event.data);


    
    jQuery("#year_calendar").html(wizard_date_current.getFullYear());

    //ate.setMonth(0); // Reset month to January
    jQuery(".active-month").removeClass("active-month");
    jQuery(".months-row").children().eq(wizard_date_current.getMonth()).addClass("active-month");
    init_calendar(wizard_date_current);

    date_click(wizard_date_current)
   
}


// Event handler for when the year left-button is clicked
function prev_month(event) {
    jQuery("#dialog").hide(250);
    var current = event.data.date;

    var prev = new Date();
    if (wizard_date_current.getMonth() == 0) {
        console.log('mes 0',wizard_date_current);
        var prev = new Date(wizard_date_current.getFullYear() - 1, 11, 1);
    } else {
        console.log('mes normal',wizard_date_current);
        var prev = new Date(wizard_date_current.getFullYear(), wizard_date_current.getMonth() - 1, 1);
    }

    wizard_date_current = prev;

    event.data.day = wizard_date_current.getDay();
    event.data.month = wizard_date_current.getMonth() + 1;
    event.data.year = wizard_date_current.getFullYear();

    console.log('event.data',event.data);

    jQuery("#year_calendar").html(wizard_date_current.getFullYear());

    jQuery(".active-month").removeClass("active-month");
    jQuery(".months-row").children().eq(wizard_date_current.getMonth()).addClass("active-month");
    init_calendar(wizard_date_current);

    date_click(wizard_date_current)

}


// Event handler for when the year right-button is clicked
function next_year(event) {
    jQuery("#dialog").hide(250);
    var date = event.data.date;
    var new_year = date.getFullYear()+1;
    jQuery("#year_calendar").html(new_year);
    date.setFullYear(new_year);

    date.setMonth(date.getMonth()+1);

    date.setMonth(0); // Reset month to January
    jQuery(".active-month").removeClass("active-month");
    jQuery(".months-row").children().eq(0).addClass("active-month");
    init_calendar(date);
}

// Event handler for when the year left-button is clicked
function prev_year(event) {
    jQuery("#dialog").hide(250);
    var date = event.data.date;
    var new_year = date.getFullYear()-1;
    jQuery("year").html(new_year);
    date.setFullYear(new_year);
    date.setMonth(11); // Reset month to December
    jQuery(".active-month").removeClass("active-month");
    jQuery(".months-row").children().eq(11).addClass("active-month");
    init_calendar(date);
}

// Event handler for clicking the new event button
function new_event(event) {
    // if a date isn't selected then do nothing
    if(jQuery(".active-date").length===0)
        return;
    // remove red error input on click
    jQuery("input").click(function(){
        jQuery(this).removeClass("error-input");
    })
    // empty inputs and hide events
    jQuery("#dialog input[type=text]").val('');
    jQuery("#dialog input[type=number]").val('');
    jQuery(".events-container").hide(250);
    jQuery("#dialog").show(250);
    // Event handler for cancel button
    jQuery("#cancel-button").click(function() {
        jQuery("#name").removeClass("error-input");
        jQuery("#count").removeClass("error-input");
        jQuery("#dialog").hide(250);
        jQuery(".events-container").show(250);
    });
    // Event handler for ok button
    jQuery("#ok-button").unbind().click({date: event.data.date}, function() {
        var date = event.data.date;
        var name = jQuery("#name").val().trim();
        var count = parseInt(jQuery("#count").val().trim());
        var day = parseInt(jQuery(".active-date").html());
        // Basic form validation
        if(name.length === 0) {
            jQuery("#name").addClass("error-input");
        }
        else if(isNaN(count)) {
            jQuery("#count").addClass("error-input");
        }
        else {
            jQuery("#dialog").hide(250);
            console.log("new event");
            new_event_json(name, count, date, day);
            date.setDate(day);
            init_calendar(date);
        }
    });
}

// Adds a json event to event_data
function new_event_json(name, count, date, day) {
    var event = {
        "occasion": name,
        "invited_count": count,
        "year": date.getFullYear(),
        "month": date.getMonth()+1,
        "day": day
    };
    event_data["events"].push(event);
}

// Display all events of the selected date in card views
function show_events(events, year, month, day) { 
    // Clear the dates container
    jQuery(".events-container").empty();

    var month_number = '';
    var month_index = 0;
    switch (month) {
        case 'January': month_number = '01'; month_index=0; break;
        case 'February': month_number = '02'; month_index=1; break;
        case 'March': month_number = '03'; month_index=2; break;
        case 'April': month_number = '04'; month_index=3; break;
        case 'May': month_number = '05'; month_index=4; break;
        case 'June': month_number = '06'; month_index=5; break;
        case 'July': month_number = '07'; month_index=6; break;
        case 'August': month_number = '08'; month_index=7; break;
        case 'September': month_number = '09'; month_index=8; break;
        case 'October': month_number = '10'; month_index=9; break;
        case 'November': month_number = '11'; month_index=10; break;
        case 'December': month_number = '12'; month_index=11; break;
    }

    const data = new Date(year+"-"+month_number+"-"+day); // Formato AAAA-MM-DD
    const diaSemana = data.getDay(); // Retorna 3 (quarta-feira)

    console.log('diaSemana',diaSemana);

    //weekdays months   month_days


    jQuery("#available_times_date .weekdays_label").text(weekdays[diaSemana]);
    jQuery("#available_times_date .month_days_label").text(month_days[day]);
    jQuery("#available_times_date .months_label").text(months_full[month_index]);

    jQuery('.slots_medicos_identifier').hide();

    // If there are no events for this date, notify the user
    if(events.length===0) {
         jQuery('.not-event-card').show();
         jQuery(".events-container-caption").hide();
    }
    else {
        jQuery(".events-container-caption").css('display','');
        // Go through and add each event as a card to the events container
        for(var i=0; i<events.length; i++) {
          jQuery('.slots_medicos_identifier_'+  events[i].startDate.split('T')[0]).show();
        }
    }
}

// Checks if a specific date has any events
function check_events(day, month, year) {
    var events = [];
    for(var i=0; i<event_data["events"].length; i++) {
        var event = event_data["events"][i];
        if(event["day"]===day &&
            event["month"]===month &&
            event["year"]===year) {
                events.push(event);
            }
    }
    return events;
}

const months = [ 
    "January", 
    "February", 
    "March", 
    "April", 
    "May", 
    "June", 
    "July", 
    "August", 
    "September", 
    "October", 
    "November", 
    "December" 
];