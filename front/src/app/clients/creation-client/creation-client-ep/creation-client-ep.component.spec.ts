import { ComponentFixture, TestBed } from '@angular/core/testing';

import { CreationClientEpComponent } from './creation-client-ep.component';

describe('CreationClientEpComponent', () => {
  let component: CreationClientEpComponent;
  let fixture: ComponentFixture<CreationClientEpComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [CreationClientEpComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(CreationClientEpComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
