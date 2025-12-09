import { ComponentFixture, TestBed } from '@angular/core/testing';

import { MessagerieGlobaleComponent } from './messagerie-globale.component';

describe('MessagerieGlobaleComponent', () => {
  let component: MessagerieGlobaleComponent;
  let fixture: ComponentFixture<MessagerieGlobaleComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [MessagerieGlobaleComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(MessagerieGlobaleComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
