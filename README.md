# Development environment

The first action you might do to make it work is to change the values from .env. For VITE_DEV_SERVER_URL and VITE_HOST entries you must know the current server ip and put there. The good news is that doing so, you can even develop remotely, but this step must not be skiped.

The current setup environment is designed to run in a development setup.

You will find the script `build_first_time.sh` to run to build the environment.

**Server:** For developmet, the application can run both served by Apache, or also using the Laravel server. Is the last case, run the `composer dev` command and use the port 8009.

If You want to use Apache, you may use the port 3490 with your localhost. It also will works with remote development, include the hmr and further frontent assets.

In the root folder, you can find `start_server.sh` file. It works in Mac or Linux (not in Windows). Just make it executable and run to automacally start the development server. *Notice* the it assumes that the environment already has been built with Docker.

**Frontend:** Builded with node and Vite.

The command composer dev automatically builds the frontend for development. Check the `composer.json` file, in the `scripts` section.

## Tests

The application already ship with a `.env.testing` environment file. Then, you also must assure that your development environment have a database called `my_contents_test` (or whatever you want, if `.env.testing` is changed).
To make tests works, the front must be builded. You can just keep the development server running before running tests. Just ensure that you run `composer dev` before running tests.

## Architecture

The most generic entity in the application is the *Content*. Actually, its table is just one column, having the *content* id.

All other information about the content is stored in the *Meta* data.

This way allows the greatest flexibility for content data. Thus, not the most performant, as consuming the content data always means making a cross table query (*joins*), but the design was the one to allow the gratest flexibility.

## Content Metadata

Each *Metadata* entry belongs to a *Content*. Several metadata can belongs to the content.
