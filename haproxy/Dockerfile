FROM amazonlinux:2023

RUN dnf update -y && \
    dnf install -y haproxy && \
    dnf clean all


# Copy your config
COPY haproxy.cfg /etc/haproxy/haproxy.cfg

EXPOSE 80

# Run HAProxy in the foreground

CMD ["haproxy", "-f", "/etc/haproxy/haproxy.cfg", "-db"] 
