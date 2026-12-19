#!/bin/bash

docker compose up -d --build
docker exec -it my_contents composer dev
