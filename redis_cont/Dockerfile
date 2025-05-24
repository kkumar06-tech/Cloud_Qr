FROM amazonlinux:2023

# Install build tools and dependencies
RUN dnf update -y && \
    dnf install -y gcc gcc-c++ make tcl tar gzip curl jemalloc-devel --allowerasing && \
    dnf clean all

# Download and build Redis from source
WORKDIR /tmp
RUN curl -O http://download.redis.io/redis-stable.tar.gz && \
    tar xzvf redis-stable.tar.gz

WORKDIR /tmp/redis-stable
RUN make -j$(nproc) && make install

# Expose Redis default port
EXPOSE 6379

# Run Redis server in foreground
CMD ["redis-server", "--protected-mode", "no"]
