# Site institucional (inventour.com.br)

Softsul Software e Zapping Consultoria. Página única de apresentação do
InvenTour para prefeituras, COMTUR, IGR, turismólogos e consultores.

- `index.php`: a página publicada (HTML e CSS em um arquivo, sem PHP).
- Onde está: servidor CentOS 8 (44.209.239.73), em
  `/home/www/inventour.com.br/index.php`, com `assets/` (icone.svg é o
  emblema, igual a `public/assets/marca/emblema.svg`). Acesso:
  `sudo ssh -i /root/chaves/centos8.pem centos@44.209.239.73`.
- Versões anteriores no CentOS: `/root/inventour-antes-20261114` (o "em
  breve") e `/root/inventour-antes-20261122` (a do Avise-me no lançamento) e
  `/root/inventour-antes-20261204` (a clara, antes do molde do EventCity).

Publicar:

```bash
sudo ssh -i /root/chaves/centos8.pem centos@44.209.239.73 'sudo tee /home/www/inventour.com.br/index.php >/dev/null' < docs/site-institucional/index.php
```

Desde 04/12/2026 segue o molde do site do EventCity (que tem o aspecto do
softsul.com), o mesmo do ObservaTour: fontes Stack Sans, topo fixo que troca
de tom pelo `data-tom` de cada seção, abertura escura e seções em gelo e
névoa com cartões de 30 px de raio.

O logo animado da abertura é o mesmo "mapa vivo" da entrada do painel
(`explosaoDaMarca()` em app/svg.php e marca.css), com as cores em luz sobre
o escuro e o emblema num círculo branco. Mudou lá, muda aqui também.

O Fale conosco é um modal com reCAPTCHA v2 (chave do InvenTour, domínio
inventour.com.br) que posta em `https://app.inventour.com.br/api/contato`
com o assunto `demonstracao` ou `outro`; a mensagem chega a `contato.email`
do config. Nada de mailto. As escolhas são pílulas, sem lista nativa.

Seção "Uma solução, três plataformas" (#solucao, 16/12/2026): bloco comum aos
três sites, copiado de docs/pitch-triade/site/secao-triade.html do EventCity
com data-aqui="inventour", sem mexer no texto. A pasta /triade/ (emblemas,
capa e os dois vídeos) fica só no CentOS, em /home/www/inventour.com.br/triade,
copiada de https://eventcity.com.br/triade/. Cópia anterior da página em
/root/inventour-index-antes-20261216.php. Seção Ecossistema retirada no mesmo dia
(repetia a da tríade); cópia com ela em /root/inventour-index-antes-20261216b.php.

Marca V2 (21/12/2026): manual em docs/marca-inventour-manual-v2.pdf. No
CentOS, /assets/icone.svg é o emblema novo, /assets/marca/nome.svg tem o nome
em curvas (usado no topo e no rodapé), /assets/emblema.png é a imagem de
compartilhamento (logo vertical sobre branco, 1200x630) e
/triade/emblema-inventour.svg é o emblema novo. Cópia de antes em
/root/inventour-antes-20261221. No mesmo dia a fonte do site passou de Stack Sans
para Plus Jakarta Sans (a do manual), com o espaçamento dos títulos aberto
porque o negativo era o da Stack Sans; o painel segue na Open Sans.

Vídeos novos da tríade (emblemas V2), agendados a pedido do Luiz para sábado,
26/12/2026, às 08h00: o timer inventour-triade-sabado do CentOS roda
/root/triade-sabado/trocar.sh, que guarda a versão de antes em
/root/inventour-antes-20261226 e põe no ar os dois mp4 e esta index.php (com
?v=20261226 nos vídeos). Até lá, a página no ar é a anterior, sem o ?v.
Mudança na página antes do sábado: atualizar também
/root/triade-sabado/index.php, senão a troca a desfaz.
