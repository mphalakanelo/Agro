<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\SlackMessage;


class NewUser extends Notification
{
    use Queueable;
    public $field,$ip_address,$location,$browser_name;


    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($field,$ip_address,$location,$browser_name)
    {
        //
        $this->field = $field;
        $this->ip_address = $ip_address;
        $this->location = $location;
        $this->browser_name = $browser_name;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['slack'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
   /* public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', url('/'))
                    ->line('Thank you for using our application!');
    }*/

    public function toSlack($notifiable)
    {
        $message = 'New User alert :."'.$this->field.'" location "'.$this->location.'" "ip_address'.$this->ip_address.'" "browser_name'.$this->browser_name.'"';

        return (new SlackMessage)
                ->from('Ghost', ':ghost:')
                ->to('#messages')
                ->content('Failure '.$message);
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return [
            //
        ];
    }
}
