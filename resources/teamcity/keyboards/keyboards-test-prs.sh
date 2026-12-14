#!/usr/bin/env bash
# Keyman is copyright (C) SIL Global. MIT License.

# shellcheck disable=SC2164
# shellcheck disable=SC1091

## START STANDARD BUILD SCRIPT INCLUDE
# adjust relative paths as necessary
THIS_SCRIPT="$(readlink -f "${BASH_SOURCE[0]}")"
. "${THIS_SCRIPT%/*}/../../../resources/builder.inc.sh"
## END STANDARD BUILD SCRIPT INCLUDE

. "${THIS_SCRIPT_PATH}/node-version.inc.sh"

################################ Main script ################################

builder_describe \
  "Test build of pull request" \
  "all            run all actions" \
  "node-version   select node version from package.json"

builder_parse "$@"

function do_build() {
  builder_echo "Building all keyboards"
  select_node_version
  "${REPO_ROOT}/build.sh"
  builder_echo "Finished building all keyboards"
}

cd "${REPO_ROOT}"

builder_run_action  all             do_build
builder_run_action  node-version    select_node_version
