document.addEventListener('DOMContentLoaded', () => {
  const jobsList = document.getElementById('jobs-list');

  if (!jobsList) {
    return;
  }

  fetch('../backend/get_jobs.php')
    .then((response) => {
      if (!response.ok) {
        throw new Error('Unable to load jobs');
      }
      return response.json();
    })
    .then((jobs) => {
      if (!Array.isArray(jobs) || jobs.length === 0) {
        jobsList.innerHTML = '<p>No jobs are available right now.</p>';
        return;
      }

      jobsList.innerHTML = jobs.map((job) => {
        return `
          <article class="job-card">
            <h3>${escapeHtml(job.title)}</h3>
            <p><strong>Company:</strong> ${escapeHtml(job.company)}</p>
            <p><strong>Location:</strong> ${escapeHtml(job.location)}</p>
            <p><strong>Salary:</strong> ${escapeHtml(job.salary)}</p>
            <p>${escapeHtml(job.description)}</p>
            <p><strong>Job ID:</strong> ${escapeHtml(String(job.id))}</p>
          </article>
        `;
      }).join('');
    })
    .catch((error) => {
      jobsList.innerHTML = `<p class="error">${escapeHtml(error.message)}</p>`;
      console.error(error);
    });
});

function escapeHtml(value) {
  return String(value)
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#039;');
}
