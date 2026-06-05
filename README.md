# AWS S3 File Upload with SNS Notification

## Overview
A PHP web application hosted on AWS EC2 that uploads files to Amazon S3 and sends email notifications using Amazon SNS.

## AWS Services Used
- EC2
- S3
- SNS
- IAM

## Features
- File Upload Form
- Upload to S3 Bucket
- Email Notification via SNS
- IAM Role Authentication

## Architecture

User → EC2 → S3
          ↓
         SNS → Email
