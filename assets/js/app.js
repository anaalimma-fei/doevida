document.addEventListener('DOMContentLoaded', () => {
    // Menu do site (mobile)
    const toggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.nav-links');
    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const active = nav.classList.toggle('active');
            toggle.setAttribute('aria-expanded', active);
        });
    }

    // Menu do admin (mobile)
    const adminToggle = document.querySelector('.admin-toggle');
    const adminMenu = document.querySelector('.admin-menu');
    if (adminToggle && adminMenu) {
        adminToggle.addEventListener('click', () => {
            const aberto = adminMenu.classList.toggle('aberto');
            adminToggle.setAttribute('aria-expanded', aberto);
        });
    }

    // FAQ
    document.querySelectorAll('.faq button').forEach(btn => {
        btn.addEventListener('click', () => {
            const item = btn.closest('.faq');
            item.classList.toggle('open');
            btn.setAttribute('aria-expanded', item.classList.contains('open'));
        });
    });

    // Modal de detalhes da campanha + registro de interesse
    const modal = document.getElementById('modal-campanha');
    if (modal) {
        const $ = (id) => document.getElementById(id);
        const form = $('form-interesse');
        const msg = $('i-msg');

        const preencher = (id, valor, linhaId) => {
            $(id).textContent = valor || '';
            if (linhaId) { $(linhaId).hidden = !valor; }
        };

        const abrir = (btn) => {
            const d = btn.dataset;
            $('m-nome').textContent = d.nome;
            $('m-status').textContent = d.status;
            preencher('m-instituicao', d.instituicao);
            preencher('m-data', d.data);
            preencher('m-horario', d.horario);
            preencher('m-local', d.local);
            preencher('m-tipo', d.tipo, 'm-tipo-li');
            preencher('m-telefone', d.telefone, 'm-telefone-li');
            $('m-info').textContent = d.info || '';
            $('m-mapa').href = d.mapa;
            const site = $('m-site');
            site.hidden = !/^https?:\/\//i.test(d.site || '');
            site.href = site.hidden ? '#' : d.site;
            $('m-campanha-id').value = d.id;
            form.hidden = d.status === 'Encerrada';
            $('i-nome').value = form.dataset.nome || '';
            $('i-email').value = form.dataset.email || '';
            msg.textContent = '';
            msg.className = 'form-msg';
            modal.showModal();
        };

        document.querySelectorAll('.js-detalhes').forEach(b => b.addEventListener('click', () => abrir(b)));
        modal.querySelector('.modal-close').addEventListener('click', () => modal.close());
        modal.addEventListener('click', (e) => { if (e.target === modal) { modal.close(); } });

        const alvo = new URLSearchParams(location.search).get('abrir');
        if (alvo) {
            const b = document.querySelector('.js-detalhes[data-id="' + CSS.escape(alvo) + '"]');
            if (b) { abrir(b); }
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            msg.className = 'form-msg';
            msg.textContent = 'Enviando...';
            try {
                const r = await fetch('api/interesse.php', { method: 'POST', body: new FormData(form) });
                const j = await r.json();
                msg.textContent = j.mensagem || j.erro || 'Não foi possível concluir.';
                msg.classList.add(r.ok ? 'ok' : 'erro');
                if (r.ok) { form.querySelector('[name=consentimento]').checked = false; }
            } catch (err) {
                msg.textContent = 'Erro de conexão. Tente novamente.';
                msg.classList.add('erro');
            }
        });
    }
});
