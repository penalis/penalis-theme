#!/usr/bin/env bash
set -euo pipefail

version="${1:?release version required}"
base="${2:?site base required}"
post_deploy="${3:?post-deploy command required}"
archive="${4:?uploaded archive name required}"
version_pattern='^[0-9]+\.[0-9]+\.[0-9]+$'
slug=penalis-theme

fail() {
  echo "ERROR: $*" >&2
  exit 1
}

[[ "$version" =~ $version_pattern ]] || fail 'Invalid release version.'
for path in "$base" "$post_deploy"; do
  [[ "$path" =~ ^/[A-Za-z0-9._/-]+$ && "$path" != *..* ]] || fail 'Invalid production path.'
done
[[ "$archive" =~ ^\.incoming-[0-9]+\.[0-9]+\.[0-9]+-[0-9]+-[0-9]+\.zip$ && "$archive" == ".incoming-${version}-"* ]] || fail 'Invalid upload filename.'

release_base="$base/releases/$slug"
current="$release_base/current"
theme_link="$base/public/wp-content/themes/$slug"
incoming="$release_base/$archive"
release="$release_base/$version"
[[ -d "$release_base" && ! -L "$release_base" ]] || fail 'Bootstrap the Penalis Theme release directory first.'
staging="$(mktemp -d "$release_base/.staging-${version}.XXXXXX")"

cleanup() {
  rm -f -- "$incoming"
  rm -rf -- "$staging"
}
trap cleanup EXIT

exec 9>"$release_base/.deploy.lock"
flock -w 30 9 || fail 'Another Penalis Theme deploy holds the lock.'

[[ -L "$theme_link" && -L "$current" ]] || fail 'Bootstrap the WordPress theme and current symlinks first.'
theme_target="$(readlink -- "$theme_link")"
if [[ "$theme_target" != /* ]]; then
  theme_target="$(dirname -- "$theme_link")/$theme_target"
fi
[[ "$(realpath -ms -- "$theme_target")" == "$current" ]] || fail 'The WordPress theme symlink must point to the Penalis Theme current link.'
previous="$(realpath -e -- "$current")" || fail 'The current release symlink is broken.'
[[ "$(dirname -- "$previous")" == "$release_base" && -f "$previous/style.css" ]] || fail 'The current release must be inside the Penalis Theme release directory.'

previous_version="${previous##*/}"
if [[ "$previous_version" =~ $version_pattern && "$previous_version" != "$version" && "$(printf '%s\n' "$previous_version" "$version" | sort -V | tail -n1)" == "$previous_version" ]]; then
  fail "Refusing to replace $previous_version with an older version ($version)."
fi

unzip -q "$incoming" -d "$staging"
candidate="$staging/$slug"
[[ -f "$candidate/style.css" && -f "$candidate/functions.php" ]] || fail 'Incomplete Penalis Theme release archive.'
grep -Eq "^Version:[[:space:]]+${version//./\\.}$" "$candidate/style.css" || fail 'The style.css header does not match the release version.'

if [[ -e "$release" || -L "$release" ]]; then
  [[ -d "$release" && ! -L "$release" ]] && diff -qr -- "$candidate" "$release" || fail 'The existing version differs from the release ZIP.'
else
  find "$candidate" -type d -exec chmod 755 {} +
  find "$candidate" -type f -exec chmod 644 {} +
  mv -T -- "$candidate" "$release"
fi

point_current_at() {
  ln -s -- "$1" "$staging/current.next"
  mv -Tf -- "$staging/current.next" "$current"
}

if [[ "$previous" != "$release" ]]; then
  point_current_at "$release"
fi

health_check() {
  local home_code about_code contact_code
  home_code="$(curl -sS -o /dev/null -w '%{http_code}' --max-time 15 https://penalis.com/ || echo '000')"
  about_code="$(curl -sS -o /dev/null -w '%{http_code}' --max-time 15 https://penalis.com/tentang/ || echo '000')"
  contact_code="$(curl -sS -o /dev/null -w '%{http_code}' --max-time 15 https://penalis.com/kontak/ || echo '000')"
  echo "Health check: / => ${home_code}, /tentang/ => ${about_code}, /kontak/ => ${contact_code}"
  [[ "$home_code" == 200 && "$about_code" == 200 && "$contact_code" == 200 ]]
}

if ! sudo -n -- "$post_deploy" || ! health_check; then
  if [[ "$previous" != "$release" ]]; then
    point_current_at "$previous"
    sudo -n -- "$post_deploy" || echo 'ERROR: Post-deploy hook failed during rollback.' >&2
    echo "Restored the previous Penalis Theme release ($previous_version)." >&2
  fi
  fail 'Production verification failed.'
fi

mapfile -t old_releases < <(find "$release_base" -mindepth 1 -maxdepth 1 -type d -printf '%f\n' | grep -E "$version_pattern" | sort -Vr | tail -n +6)
for old_version in "${old_releases[@]}"; do
  if [[ "$old_version" != "$version" ]]; then
    rm -rf -- "$release_base/$old_version"
  fi
done

echo "Deployed $slug v$version successfully."
