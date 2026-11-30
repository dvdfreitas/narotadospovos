# Por fazer

Lista directa do que ficou pendente. Actualizar à medida que se resolve.

---

## Antes de a loja ir para o ar

- [x] **Email de confirmação do contributo.** `ContributionConfirmed`, enviado pela
  fila quando o pagamento fica `paid`, por qualquer dos três caminhos. Sai uma só
  vez mesmo que dois caminhos confirmem ao mesmo tempo (`Payment::markAsPaid`).

- [x] **Aviso interno do contributo pago.** `ContributionReceived`, enviado pela
  mesma fila para `bazar@narotadospovos.org` (configurável por
  `BAZAR_NOTIFICATION_ADDRESS`), com o resumo e ligação ao painel. Cada email
  tem o seu trabalho e uma falha num envio não impede o outro.

- [x] **Envio de email por SMTP.** Sai de `bazar@narotadospovos.org` pelo Google
  Workspace (`smtp.gmail.com`, palavra-passe de aplicação), testado a 2026-10-23
  com `php artisan bazar:testar-email`. Valores em comentário no `.env.example`.

- [ ] **SPF e DKIM do domínio — os emails vão para o spam.** O DMARC falha porque
  nem o SPF nem o DKIM passam. Até lá, quem testa tem de procurar no spam.
  O DNS está na webhs (`ns1.webhs.org`).
  - **SPF:** o registo actual não inclui o Google e acaba em `-all`. Substituir por
    `v=spf1 ip4:194.39.124.60 include:_spf.google.com include:_spf.spambusters.email include:_spf185.serverhs.org include:_spf145.serverhs.org -all`
    (tira o `_spf145` repetido, o `+a` — mesmo IP do `ip4` — e o `+mx`, que são os
    servidores de receção do Google. Fica com 6 consultas DNS, abaixo do limite de 10.)
  - **DKIM:** não existe `google._domainkey`. Em admin.google.com → Apps → Google
    Workspace → Gmail → Autenticar email: gerar o registo (2048 bits, seletor
    `google`), criá-lo como TXT na webhs e, depois de propagar, carregar em
    "Iniciar autenticação".
  - **DMARC:** está `p=none`; pode ficar. Opcional: acrescentar
    `rua=mailto:bazar@narotadospovos.org` para receber relatórios. Passar a
    `p=quarantine` só depois de SPF e DKIM darem PASS.
  - **Verificar:** `bazar:testar-email` e, no Gmail, "Mostrar original" — SPF, DKIM e
    DMARC em PASS.

- [ ] **Email em produção.** Repetir no `.env` do servidor as linhas `MAIL_*`, e pôr
  o `schedule:run` no cron — sem ele a fila não é processada e os emails ficam
  parados na tabela `jobs`. O `bazar:testar-email` não passa pela fila: funciona
  mesmo sem cron, por isso não serve para testar o cron.
  Instruções de configuração e diagnóstico no `README.md`, em "Emails do Bazar
  Solidário e cron".

- [ ] **Ver a tarifa no contrato.** São 0,09 € por transação nos valores pequenos
  (verificado). Confirmar se se mantém fixa nos valores altos ou se passa a
  percentagem — decide se compensa vender produtos baratos avulso ou só em cabazes.

- [ ] **Preços reais.** Os do `ProductSeeder` são 0,01 € de propósito: a fase de
  testes com um grupo pequeno paga a sério, pelo valor mínimo. Cada teste custa
  0,09 € de tarifa à ifthenpay. Substituir antes de abrir.
- [ ] **Encomendas da fase de testes.** Quem testa aparece em "Quem já contribuiu"
  com 0,01 €. Antes de abrir, decidir: apagá-las (somem da lista, mas foram
  pagamentos reais e ficam no backoffice da ifthenpay) ou marcá-las como teste e
  escondê-las da lista pública e dos totais.
- [x] **Descrições dos produtos.** Os quatro produtos têm uma descrição curta do contributo de cada compra.
- [ ] **Composição real dos cabazes.** As opções Solidário e Família têm conteúdos exemplificativos para teste, apresentados na janela de descrição. Substituir pelos conteúdos reais antes da venda.
- [x] **Seleção no catálogo.** Cada variante tem uma quantidade independente, sincronizada entre o cartão e a janela de descrição. Permite combinar opções no mesmo produto (0 a 99 unidades por opção), com cálculo exato do total.
- [x] **Manter a seleção.** As quantidades ficam guardadas neste navegador e são recuperadas ao atualizar ou voltar à página. Só são repostas variantes disponíveis, dentro dos limites permitidos; os preços vêm sempre do catálogo atual.
- [x] **Limpar a seleção.** “Limpar tudo” repõe todas as opções a zero e remove as quantidades guardadas, incluindo produtos que já não estão no catálogo. A seleção inicial é vazia e mantém-se vazia após refresh.
- [ ] **Ligar o catálogo ao checkout.** Os botões Comprar seleção, no topo e no fundo, abrem o resumo conjunto mas ainda não criam uma encomenda. Ao implementar, validar a quantidade no servidor e recalcular o total com o preço da variante na base de dados.
- [x] ~~Validar `migrate:fresh --seed`~~ — feito a 2026-10-19, sem erros.

## Acessibilidade da página

### Acesso (quem lá chega)

- [ ] `/bazar-solidario` está **aberta a quem tiver o link** (`/loja-solidaria`, o nome anterior, redirecciona para lá). Tem `X-Robots-Tag: noindex, nofollow`, logo não é indexada — mas não é privada.
- [ ] Decidir antes de aceitar pagamentos reais: deixar aberta, pôr palavra-passe, ou mudar para um caminho não adivinhável.
- [ ] A página **não está no menu**. Se um dia for para o menu, rever o `noindex`.

### Acessibilidade web (a11y)

- [x] Botões "Comprar seleção" identificam o número total de unidades e o valor conjunto para leitores de ecrã. O resumo discrimina produtos, variantes e quantidades.
- [ ] Verificar contraste das cores (`text-neutral-600` sobre branco).
- [ ] Garantir navegação por teclado no fluxo de compra.
- [ ] O preço `4,20 €` é lido bem? Confirmar com leitor de ecrã.
- [ ] Formulário de checkout: `label` associado a cada campo, erros ligados por `aria-describedby`.

## ifthenpay / MB Way

- [x] ~~URL de callback no backoffice~~ — **dispensado.** Usamos o `notificationUrl`,
  enviado em cada pedido. Não é preciso Chave de Backoffice nem corrigir o URL antigo.
  O que lá está (um túnel `sail share` morto) fica inofensivo: nunca dispara, porque
  só dispararia num pagamento bem sucedido e não dependemos dele.
- [ ] **Chave anti-phishing é adivinhável** (nome da organização + ano). Deixou de ser
  crítica — a notificação que usamos é autenticada por HMAC, não por esta chave. Só
  volta a importar se algum dia se activar o callback do backoffice.
- [ ] **`APP_URL` está vazio** no `.env`. Preencher: o `notificationUrl` é construído
  a partir dele, e sem APP_URL não há como gerar o endereço absoluto.
- [ ] **Nunca registar a `mbWayKey` nos logs.** O código antigo fazia-o; não repetir.
- [x] ~~Confirmar o valor mínimo por transação~~ — 0,50 € passou (2026-10-19).
- [ ] Guardar cópia do `storage/logs/laravel.log` antes de `migrate:fresh` — é a prova de que a REST v2 funciona.

## Campanha GivingWeek 2026 (`/givingtuesday`)

- [ ] **`og:image` com endereço absoluto.** O `layouts/guest.blade.php` escreve
  `<meta property="og:image" content="@yield('social_image')">`, e todas as páginas
  passam um caminho relativo (`/posters/...`). O Facebook exige endereço absoluto:
  quem faz a recolha é um servidor deles, que não sabe de que domínio veio o caminho.
  Afecta todas as páginas que definem `social_image`, não só esta — as histórias
  todas partilham sem imagem. Correcção no layout, com `url()` à volta do `yield`.

- [ ] **Imagem de partilha em 1200×630.** O cartaz é 1080×1350, ao alto. As
  pré-visualizações são ao comprido, por isso fica cortado em cima e em baixo.
  Vale uma versão própria para partilha.

- [ ] **Limpar os recortes sem uso:** `public/images/campanhas/2026/dar-leite-hero.jpg`
  (a banda da fotografia) e `givingtuesday.png` (o logótipo), do desenho anterior da
  página. O `mbway.png` e o `ser-solidario.png` continuam a ser usados.

- [ ] **Logótipo oficial do GivingTuesday.** O que está é um recorte do cartaz,
  268×108 px. O kit da marca deles tem SVG. Substituir o ficheiro chega, o código
  não muda.

- [ ] **Fotografia do grupo sem o título gravado.** Permitia pôr o "Dar Leite, Dar
  Futuro" em HTML, que acompanha o tamanho do ecrã, em vez de encolher com a imagem.

- [ ] **Barra de progresso do angariado.** Hoje a página mostra só a meta de 1 600 €.
  Implica contar os donativos confirmados da campanha.

- [ ] **Decidir se entra no menu.** Hoje é acessível por link directo e pelo cartaz
  da página "Como ajudar".

## Dívida técnica conhecida

- [ ] **Dois testes antigos falham, por razões próprias e não do código.**
  `Tests\Feature\ExampleTest` pede `/` e espera 200, mas não corre migrações: a
  homepage mostra o próximo evento, a consulta à tabela `events` rebenta na base
  sqlite vazia e a página devolve 500. Ou acrescentar `RefreshDatabase`, ou apagar
  o teste, que é o do esqueleto do Laravel.
  `Tests\Feature\PagesResponseTest` chama `Story::factory()` e não existe nenhum
  `Database\Factories\StoryFactory` no repositório; além disso ainda espera ver
  "Stories" numa página que passou a ser `/noticias`. O
  `StoriesAndPartnersPagesTest` já cobre o mesmo terreno — provavelmente este
  ficheiro devia desaparecer.


- [ ] **`ADMIN_EMAILS` errado ou em falta deixa o administrador às escuras.** A lista
  de administradores vem do `.env` (`config/app.php`, `admin_emails`; Gate `admin`
  no `AppServiceProvider`). Se faltar, tiver uma gralha, ou a conta não tiver o
  email verificado, não há erro nenhum: `/admin/pagamentos` e `/admin/parceiros`
  dão um 403 seco, o painel esconde a secção do bazar e os botões "Gerir", e o
  menu perde "Pagamentos" — parece que o site está avariado. Com `config:cache`,
  mudar o `.env` também não tem efeito até correr `php artisan config:clear`.
  Hipóteses, por ordem de esforço:
  - um 403 próprio que, a quem tem sessão, explica a causa (email não está em
    `ADMIN_EMAILS`, ou não está verificado);
  - um aviso no arranque/`php artisan about` quando a lista está vazia em produção;
  - passar o papel para a base de dados (`users.is_admin`), gerido por comando,
    e deixar de depender do `.env`.

- [ ] **Validar o dígito de controlo do NIF.** Hoje valida-se só `digits:9`, que
  aceita `123456789`. Como vai num recibo, um NIF com gralha é um problema real.
  São ~10 linhas: somar os 8 primeiros dígitos com pesos 9..2 e comparar o resto.

- [ ] **Dois testes antigos falham** por configuração, não por código:
  `ExampleTest` (classe PHPUnit clássica, não apanha o `RefreshDatabase` do Pest) e
  `PagesResponseTest` (faz `artisan('migrate')` à mão, que não combina com SQLite em memória).
- [ ] `config/database.php:61` usa `PDO::MYSQL_ATTR_SSL_CA`, obsoleta no PHP 8.4.
  Faz todos os testes aparecerem como *deprecated* embora passem.

- [ ] **Dois estilos para estados no mesmo projecto.** `Donation` usa um enum (`DonationStatus`),
  `Payment` e `Order` usam constantes de classe. Unificar em enums quando houver tempo.
- [ ] `Donation` usa `$guarded = []` — tudo é gravável em massa. Rever quando houver dados de facturação.
- [ ] Considerar *soft deletes* em `products` se vier a existir admin com botão de apagar.
  Não urgente: a cópia congelada em `order_items` já protege as encomendas.
- [ ] A página de admin `admin.donations-index` **não tem rota**. É inalcançável.
- [ ] **Rotas do Natal comentadas** em `routes/web.php` (`/natal`, `/cards/christmas/{code}`, `/natal/privacidade`).
  Desactivadas porque o modal cria donativos sem pedir pagamento. Descomentar quando o MB Way funcionar
  e a campanha arrancar — nada no menu aponta para lá, por isso é só tirar os `//`.
- [ ] O modal do Natal cria donativos mas **não pede pagamento** (desligado de propósito na limpeza). Religar ao novo cliente MB Way.
- [ ] Os testes usam `DB_DATABASE=testing` na mesma instância de MySQL local. Confirmar que essa base existe, ou pôr `DB_CONNECTION=sqlite` + `:memory:` no `phpunit.xml`.

## Decisões adiadas (não fazer já)

- **Contabilidade das necessidades:** `em falta = quantity − financiado − entregue em espécie`.
  Só pagamentos **confirmados** podem contar, senão qualquer um faz desaparecer uma campanha
  iniciando pagamentos MB Way que nunca aprova.
- **Entregas em espécie:** registar intenção e confirmar entrega.
- **Histórico de preços:** tabela própria com `valid_from`. Só se os preços passarem a mudar com frequência.
- **Tabela `units`:** vocabulário controlado para as unidades base. Só se a loja crescer.
- **Checkout com vários produtos.** O catálogo já reúne vários produtos e variantes num resumo conjunto; falta criar e pagar a encomenda correspondente.
- **Histórico do comprador.** Quem criar conta com o mesmo email deve poder ver o
  que já comprou e contribuiu. Os dados já lá estão (`orders.buyer_email`,
  `donations.donor_email`); falta ligar, por `orders.user_id` nullable.
  **Só mostrar histórico a contas com email verificado** — senão basta registar-se
  com o email de outra pessoa para ver o que comprou, com nome, NIF e morada.
  Implica que a base de produção nunca seja limpa.
- **Guardar os dados do comprador** para não os repetir na compra seguinte.
  Decidir entre conta de utilizador (o Jetstream já lá está) ou só preenchimento
  automático no browser. Se for conta, acrescentar `orders.user_id` nullable —
  é barato de acrescentar depois, por isso não se faz já.
- **NIF:** hoje é `nullable` e opcional no formulário. Confirmar com a contabilidade
  se o Bazar Solidário é venda (NIF dispensável) ou donativo (NIF permite dedução no IRS).
- **Facturação pelo site.** Exige software certificado pela AT. Hoje a factura é emitida fora.

## Para rever com calma

- [ ] **`Cache::add()` como trava.** Usado em `shop/index.blade.php`, no
  `checkPayment`, para a consulta à API do MB Way não correr mais do que uma vez
  a cada 10 segundos por pagamento.

  `Cache::add(chave, valor, segundos)` escreve **só se a chave não existir** e
  devolve `true`; se já existir, não faz nada e devolve `false`. Como cada pedido
  HTTP é um processo PHP novo, uma variável não serviria — a cache é o único sítio
  onde "há 3 segundos já perguntei" sobrevive entre pedidos.

  O que falta perceber é porque não se usa `Cache::has()` seguido de `Cache::put()`:
  entre as duas instruções há um intervalo em que dois pedidos simultâneos veem
  ambos "não existe" e ambos chamam a API. O `add` faz as duas numa operação
  indivisível. Mesma ideia do índice único na base de dados.
