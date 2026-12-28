# shellcheck shell=bash
#
# Keyman is copyright (C) SIL Global. MIT License.
#

. "${REPO_ROOT}/tools/jq.inc.sh"

#
# Use nvm to select the version of node.js defined in package.json/engines/node
#
function select_node_version() {
  local NODE_VERSION
  NODE_VERSION="$("$JQ" -r '.engines.node' "${REPO_ROOT}/package.json")"
  builder_echo grey "Use nvm to select node version $NODE_VERSION"
  nvm use "$NODE_VERSION"
}
