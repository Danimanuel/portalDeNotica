document.addEventListener('DOMContentLoaded', () => {

    // =====================
    // FORM1
    // =====================
    const form1 = document.getElementById('form1');

    if(form1){

        form1.addEventListener('submit', async function(e){

            e.preventDefault();

            const formData = new FormData(this);

            try {

                const resposta = await fetch('sobreNos.php', {

                    method: 'POST',
                    body: formData

                });

                const dados = await resposta.json();

                mostrarNotificacao(
                    dados.mensagem,
                    dados.status
                );

            } catch(error) {

                console.log(error);

                mostrarNotificacao(
                    'Erro no servidor!',
                    'erro'
                );
            }

        });

    }

    // =====================
    // FORM2
    // =====================
    const form2 = document.getElementById('form2');

    if(form2){

        form2.addEventListener('submit', async function(e){

            e.preventDefault();

            const formData = new FormData(this);

            try {

                const resposta = await fetch('sobreNos.php', {

                    method: 'POST',
                    body: formData

                });

                const dados = await resposta.json();

                mostrarNotificacao(
                    dados.mensagem,
                    dados.status
                );

            } catch(error) {

                console.log(error);

                mostrarNotificacao(
                    'Erro ao enviar imagens!',
                    'erro'
                );
            }

        });

    }

});

function mostrarNotificacao(mensagem, tipo){

    const notificacao = document.getElementById('notificacao');

    notificacao.innerText = mensagem;

    notificacao.classList.remove('hidden');

    if(tipo === 'sucesso'){

        notificacao.classList.remove('bg-red-500');

        notificacao.classList.add('bg-green-600');

    } else {

        notificacao.classList.remove('bg-green-600');

        notificacao.classList.add('bg-red-500');
    }

    setTimeout(() => {

        notificacao.classList.add('hidden');

    }, 3000);
}