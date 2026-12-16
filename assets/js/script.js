// ===== Cadastro de cliente: preenche o endereco pelo CEP (API ViaCEP) =====
function buscarEndereco() {
    var cep = document.getElementById('cep').value;
    cep = cep.replace('-', '');

    if (cep.length != 8) {
        return; // so busca se tiver 8 numeros
    }

    fetch('https://viacep.com.br/ws/' + cep + '/json/')
        .then(function (resposta) {
            return resposta.json();
        })
        .then(function (dados) {
            if (dados.erro) {
                alert('CEP não encontrado!');
                return;
            }
            document.getElementById('logradouro').value = dados.logradouro;
            document.getElementById('bairro').value = dados.bairro;
            document.getElementById('cidade').value = dados.localidade;
            document.getElementById('uf').value = dados.uf;
            document.getElementById('numero').focus();
        });
}

// ===== Carrinho: busca o CEP e calcula o frete =====
function calcularFrete() {
    var cep = document.getElementById('cep-entrega').value;
    cep = cep.replace('-', '');

    if (cep.length != 8) {
        alert('Digite um CEP com 8 números!');
        return;
    }

    // 1) busca o endereco na ViaCEP
    fetch('https://viacep.com.br/ws/' + cep + '/json/')
        .then(function (resposta) {
            return resposta.json();
        })
        .then(function (endereco) {
            if (endereco.erro) {
                alert('CEP não encontrado!');
                return;
            }

            // guarda o endereco nos campos escondidos do formulario de finalizar
            document.getElementById('f-cep').value = cep;
            document.getElementById('f-logradouro').value = endereco.logradouro;
            document.getElementById('f-bairro').value = endereco.bairro;
            document.getElementById('f-cidade').value = endereco.localidade;
            document.getElementById('f-uf').value = endereco.uf;

            // 2) pergunta ao PHP quanto e o frete para esse estado
            fetch('frete.php?uf=' + endereco.uf)
                .then(function (resposta) {
                    return resposta.json();
                })
                .then(function (frete) {
                    if (frete.erro) {
                        alert(frete.erro);
                        return;
                    }

                    // 3) mostra o resultado na tela
                    document.getElementById('resultado-frete').innerHTML =
                        '<p>📍 ' + endereco.logradouro + ', ' + endereco.bairro + ' — ' + endereco.localidade + '/' + endereco.uf + '</p>' +
                        '<p>🚚 Frete (' + frete.regiao + '): <strong>R$ ' + frete.valor.toFixed(2).replace('.', ',') + '</strong>' +
                        ' — chega em até ' + frete.prazo + ' dias úteis</p>' +
                        '<p class="preco">Total: R$ ' + frete.total.toFixed(2).replace('.', ',') + '</p>';

                    // mostra o formulario de finalizar compra
                    document.getElementById('form-finalizar').style.display = 'block';
                });
        });
}
