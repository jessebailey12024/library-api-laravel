FROM mysql:8.0

# Allow root to connect from other containers (Docker networking)
ENV MYSQL_ROOT_HOST=%

# Keep the mysql_native_password login method
RUN echo '[mysqld]' > /etc/mysql/conf.d/laravel.cnf \
    && echo 'default-authentication-plugin=mysql_native_password' >> /etc/mysql/conf.d/laravel.cnf

# Documents the port; it is not published to the host
EXPOSE 3306
