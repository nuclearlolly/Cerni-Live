#!/bin/sh
# Gerado pelo CodeAnvil. Corre a cada arranque do contentor: o ambiente (APP_KEY, base de dados, ...) so existe agora, nao no build.
# NAO corre migracoes: configure o comando de migracao no site do CodeAnvil (php artisan migrate --force).
set -eu
cd /var/www/html

# Rootfs so de leitura: storage/, bootstrap/cache e /tmp sao tmpfs (ou volume) e chegam VAZIOS; as pastas que o Laravel e o Apache esperam criam-se aqui.
mkdir -p /tmp/apache2/lock storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

# Segredos do site: o agente de no escreve um ficheiro por segredo em /run/secrets (nome ^[A-Z][A-Z0-9_]{0,63}$, 0400) e o Laravel so le variaveis de ambiente.
# Exportam-se aqui, antes de qualquer `php artisan` (o config:cache grava o que ve agora). O valor e o conteudo exacto do ficheiro (newlines incluidos), nunca passa por eval nem e impresso.
# Um segredo do site ganha a uma variavel com o mesmo nome vinda da imagem: foi o operador quem o definiu.
# A excepcao sao APP_ROUTES_CACHE e VIEW_COMPILED_PATH, que sao do CodeAnvil (ver a cache de rotas e as vistas compiladas): sao ignorados, com um aviso que diz o nome, nunca o valor.
if [ -d /run/secrets ]; then
  for secret_file in /run/secrets/*; do
    [ -f "$secret_file" ] && [ ! -L "$secret_file" ] || continue
    secret_name=${secret_file##*/}
    case $secret_name in
      [A-Z]*) ;;
      *) continue ;;
    esac
    case $secret_name in
      *[!A-Z0-9_]*) continue ;;
    esac
    [ ${#secret_name} -le 64 ] || continue
    case $secret_name in
      APP_ROUTES_CACHE|VIEW_COMPILED_PATH)
        echo "CodeAnvil: aviso: o segredo $secret_name e ignorado: o valor dessa variavel e o da imagem ou o do CodeAnvil." >&2; continue ;;
    esac
    secret_value=$(cat "$secret_file" && printf x) || continue
    export "$secret_name=${secret_value%x}"
  done
  unset secret_file secret_name secret_value
fi

# A cache de rotas e de cada contentor. O volume de bootstrap/cache pode ser partilhado (web, agendador, migracao) e um servico lia ou apagava a cache que outro
# estava a gerar. O Dockerfile ja define o mesmo caminho (o docker exec ve-o); repete-se aqui para um Dockerfile alterado pelo cliente.
# O ficheiro antigo do volume nao se apaga: um contentor com a imagem anterior pode estar a le-lo.
route_cache_dir=/tmp/codeanvil-cache
export APP_ROUTES_CACHE="$route_cache_dir/routes-v7.php"
refuse_route_cache_dir() {
  echo "erro: $route_cache_dir ja existe e nao e uma pasta deste utilizador (ou e uma ligacao simbolica): o arranque e recusado." >&2
  exit 1
}
route_cache=1
if [ -L "$route_cache_dir" ]; then
  refuse_route_cache_dir
elif [ -e "$route_cache_dir" ]; then
  [ -d "$route_cache_dir" ] && [ -O "$route_cache_dir" ] || refuse_route_cache_dir
  chmod 0700 "$route_cache_dir"
  find "$route_cache_dir" -mindepth 1 -delete
elif ! mkdir -m 0700 "$route_cache_dir" 2>/dev/null; then
  if [ -e "$route_cache_dir" ] || [ -L "$route_cache_dir" ]; then refuse_route_cache_dir; fi
  # APP_ROUTES_CACHE fica a apontar para um ficheiro que nao existe: sem ela o Laravel voltava a ler a cache do volume.
  echo "aviso: sem cache de rotas (nao foi possivel criar $route_cache_dir: /tmp nao e gravavel)" >&2
  route_cache=0
fi

# As vistas compiladas tambem sao de cada contentor: o view:cache apaga a pasta delas antes de compilar e, num volume partilhado, levava as do outro.
# Exporta-se antes do config:cache, que grava o caminho. Sem a pasta de cima, ou sem esta, fica o caminho do projecto.
views_dir=
if [ "$route_cache" = 1 ] && mkdir -m 0700 "$route_cache_dir/views" 2>/dev/null; then
  views_dir="$route_cache_dir/views"
  export VIEW_COMPILED_PATH="$views_dir"
fi

# Nome deste contentor para os temporarios das pastas partilhadas: o PID sozinho repete-se de contentor para contentor. Curto, porque o PHP corta o nome dos seus temporarios.
instance=$(hostname 2>/dev/null | tr -cd 'A-Za-z0-9-' | cut -c1-32) || instance=
[ -n "$instance" ] || instance=$(tr -cd 'a-f0-9' 2>/dev/null </proc/sys/kernel/random/uuid | cut -c1-32) || instance=
[ -n "$instance" ] || instance=$(date +%s)
instance="$instance.$$"

# O config:cache apaga o config.php antes de o escrever: outro contentor do mesmo volume que o leia nesse intervalo falha ("not serializable").
# Escreve-se ao lado e troca-se no fim, e o mesmo para packages.php e services.php. As tres variaveis so mudam no package:discover e no config:cache.
# Vazio ou "null" e o mesmo que nao definido.
case ${APP_CONFIG_CACHE-} in
  ''|[Nn][Uu][Ll][Ll]|'(null)') unset APP_CONFIG_CACHE ;;
esac
case ${APP_PACKAGES_CACHE-} in
  ''|[Nn][Uu][Ll][Ll]|'(null)') unset APP_PACKAGES_CACHE ;;
esac
case ${APP_SERVICES_CACHE-} in
  ''|[Nn][Uu][Ll][Ll]|'(null)') unset APP_SERVICES_CACHE ;;
esac
config_cache=${APP_CONFIG_CACHE:-bootstrap/cache/config.php}
packages_cache=${APP_PACKAGES_CACHE:-bootstrap/cache/packages.php}
services_cache=${APP_SERVICES_CACHE:-bootstrap/cache/services.php}
config_new="$config_cache.$instance.new"
packages_new="$packages_cache.$instance.new"
services_new="$services_cache.$instance.new"
# Restos de um contentor morto a meio. So os de ha mais de 1 hora: o comando demora segundos, e um mais recente pode ser de outro contentor que ainda o escreve.
for cache_file in "$config_cache" "$packages_cache" "$services_cache"; do
  find "$(dirname "$cache_file")" -maxdepth 1 -type f -name "${cache_file##*/}.*.*.new*" -mmin +60 -delete 2>/dev/null || true
done
unset cache_file
apagar_novos() {
  rm -f "$config_new" "$config_new"?????? "$packages_new" "$packages_new"?????? "$services_new" "$services_new"?????? || true
}
artisan_novo() {
  env APP_CONFIG_CACHE="$config_new" APP_PACKAGES_CACHE="$packages_new" APP_SERVICES_CACHE="$services_new" php artisan "$@"
}
# Os dois comandos arrancam a aplicacao e liam os ficheiros do arranque anterior: os segredos de entao no config.php (um provider que use a base no
# arranque impedia o contentor de arrancar) e, nos outros dois, um provider que a imagem nova ja nao tem. Apontam para os ficheiros novos, que ainda
# nao existem; um resto de um contentor do mesmo nome, morto a meio, apaga-se antes.
apagar_novos
if ! artisan_novo package:discover --ansi; then
  apagar_novos
  echo "erro: package:discover falhou; a cache anterior nao foi alterada" >&2
  exit 1
fi
if ! artisan_novo config:cache; then
  apagar_novos
  echo "erro: config:cache falhou; o config.php anterior nao foi alterado" >&2
  exit 1
fi
# trocar NOVO FINAL: sem ficheiro novo (a aplicacao nao o escreve) o final fica como esta.
trocar() {
  [ ! -f "$1" ] || mv -f "$1" "$2" 2>/dev/null
}
if [ -d "$config_cache" ] || [ -d "$packages_cache" ] || [ -d "$services_cache" ] \
  || ! trocar "$packages_new" "$packages_cache" || ! trocar "$services_new" "$services_cache" || ! mv -f "$config_new" "$config_cache" 2>/dev/null; then
  apagar_novos
  echo "erro: nao foi possivel trocar o config.php, o packages.php ou o services.php; o config.php anterior nao foi alterado" >&2
  exit 1
fi
# Cache de rotas so quando se prova que nao perde rotas. O route:cache arranca uma segunda app no MESMO processo PHP: um routes/*.php incluido com
# require_once ja foi lido pela primeira app e fica fora do cache, e as rotas dele dao 404.
# Conta-se as rotas sem cache e com cache pelo router da app arrancada (o bootstrap da consola carrega as rotas do cache se existir, senao do web.php).
# Nao se usa o route:list: instancia os controllers e rebenta num construtor que use request()->route(), e o site ficava sem cache para sempre.
# Se o route:cache falhar (rotas com closure), se a contagem falhar ou se nao bater, segue-se sem cache de rotas: o site funciona na mesma, so arranca um pouco mais devagar.
contar_rotas() {
  n=$(php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo count($app["router"]->getRoutes());' 2>/dev/null) || n=-1
  case $n in ''|*[!0-9]*) n=-1 ;; esac
  echo "$n"
}
if [ "$route_cache" = 1 ]; then
  php artisan route:clear >/dev/null
  rotas_sem_cache=$(contar_rotas || echo -1)
  rotas_com_cache=-1
  if php artisan route:cache; then rotas_com_cache=$(contar_rotas || echo -1); fi
  if [ "$rotas_sem_cache" -lt 0 ] || [ "$rotas_sem_cache" != "$rotas_com_cache" ]; then
    echo "aviso: sem cache de rotas (route:cache falhou ou perdia rotas: $rotas_sem_cache sem cache, $rotas_com_cache com cache)" >&2
    php artisan route:clear
  fi
fi
# Um config/view.php pode nao ler VIEW_COMPILED_PATH: confirma-se o caminho que a app arrancada usa, pelo codigo de saida (um aviso do PHP nao o estraga).
if [ -n "$views_dir" ] && ! php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); exit($app["config"]["view.compiled"] === getenv("VIEW_COMPILED_PATH") ? 0 : 3);' >/dev/null 2>&1; then
  echo "aviso: as vistas compiladas nao ficam na pasta deste contentor (o config/view.php nao le VIEW_COMPILED_PATH, ou nao foi possivel confirmar): numa pasta partilhada, o view:cache de um contentor apaga as vistas do outro" >&2
fi
php artisan view:cache || echo "aviso: view:cache falhou; as vistas compilam no primeiro pedido" >&2
# public/storage ja vem criado na imagem (o rootfs e so de leitura); so se cria aqui se alguem o tiver removido e for gravavel.
[ -e public/storage ] || [ -L public/storage ] || php artisan storage:link

exec "$@"
