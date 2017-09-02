#!/bin/bash

# =============================================================================
# Start, stop, restart services
# Author: Rex Zeng
# Notice: BEFORE MODIFYING THIS FILE, PLZ **FULLY** UNDERSTAND
#         WHAT YOU ARE DOING AND HOW THE SCRIPT WILL PERFORM.
# =============================================================================

set -e

for i in mynuaa_db mynuaa_php mynuaa_nginx mynuaa_mc mynuaa_parsoid
do
    docker "$1" $i
done
