#!/bin/bash
docker rm -f dark_embargo
docker build --tag=dark_embargo .
docker run -p 1337:80 -it --rm --name=dark_embargo dark_embargo