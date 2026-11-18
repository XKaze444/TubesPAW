
document.addEventListener('DOMContentLoaded', () => {
    const picker = document.getElementById('roleSelect');
    if (!picker) return;

    const trigger = document.getElementById('roleSelectTrigger');
    const menu = document.getElementById('roleSelectMenu');
    const input = document.getElementById('role');
    const display = document.getElementById('roleSelectValue');
    const options = menu.querySelectorAll('.role-select-option');

    function selectRole(option) {
        const name = option.dataset.value;
        const icon = option.dataset.icon;
        const color = option.dataset.color;
        const label = name.charAt(0).toUpperCase() + name.slice(1);

        input.value = name;
display.innerHTML = `
    <span class="role-select-current">
        <span class="role-select-icon" style="--role-color:${color}">
            <span class="u-glyph" style="--icon:url('${icon}')"></span>
        </span>
        <strong>${label}</strong>
        <span class="role-select-badge" style="--role-color:${color}">
            ${label}
        </span>
    </span>
`;
        options.forEach(item => item.classList.remove('selected'));
        option.classList.add('selected');

        picker.classList.remove('open');
    }

    trigger.addEventListener('click', () => {
        picker.classList.toggle('open');
    });

    options.forEach(option => {
        option.addEventListener('click', () => selectRole(option));

        if (option.dataset.value === input.value) {
            selectRole(option);
        }
    });

    document.addEventListener('click', event => {
        if (!picker.contains(event.target)) {
            picker.classList.remove('open');
        }
    });
});
