// document.addEventListener('DOMContentLoaded', function () {
//     const calendarWidget = document.getElementById('trad-google-calendar-widget');
//     if (!calendarWidget) return;

//     const apiKey = calendarWidget.dataset.apiKey;
//     const calendarId = calendarWidget.dataset.calendarId;
//     const eventLimit = calendarWidget.dataset.eventLimit;

//     const apiUrl = `https://www.googleapis.com/calendar/v3/calendars/${encodeURIComponent(calendarId)}/events?maxResults=${eventLimit}&orderBy=startTime&singleEvents=true&key=${apiKey}`;

//     fetch(apiUrl)
//         .then(response => response.json())
//         .then(data => {
//             if (data.items) {
//                 const events = data.items.map(event => {
//                     const { summary, start, location } = event;
//                     return `
//                         <div class="event">
//                             <h4>${summary}</h4>
//                             <p>${new Date(start.dateTime || start.date).toLocaleString()}</p>
//                             <p>${location || ''}</p>
//                         </div>`;
//                 }).join('');
//                 calendarWidget.innerHTML = events;
//             } else {
//                 calendarWidget.innerHTML = '<p>No upcoming events found.</p>';
//             }
//         })
//         .catch(error => {
//             calendarWidget.innerHTML = '<p>Failed to load events. Check your API key and Calendar ID.</p>';
//             console.error(error);
//         });
// });
